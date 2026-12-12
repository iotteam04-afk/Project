
#!/usr/bin/env python3
"""
SUASploitable shop VM randomization.

Uses the SUASecLab framework to:
- Configure the base system and SSH.
- Randomize six shop challenges.
- Guarantee at least one business-logic challenge.
- Generate flags and passwords.
- Install the shop application and its database.
- Generate configuration.json, flags.txt and install_script.sh.
"""

from configuration import Configuration
import environment
import identities
import json
import password
import random
import webserver

WEB_ROOT = "/var/www/html"
SHOP_SRC = "/tmp/shop"
SHOP_JSON = "/tmp/shop_challenges.json"

# id, description, probability, initial-access challenge
CHALLENGES = [
    ("c1", "price manipulation", 50, False),
    ("c2", "negative quantity", 50, False),
    ("c3", "other customers' orders", 50, False),
    ("c4", "coupon reuse", 40, False),
    ("c5", "SQL injection login", 30, True),
    ("c6", "weak staff password", 30, True),
]

BUSINESS_LOGIC = ["c1", "c2", "c3", "c4"]

config = Configuration()

# Standard SUASecLab configuration
config = environment.unattended(config)
config = environment.ssh(config)

# The shop always uses Apache + PHP + MariaDB.
config.conf_dict["webserver"]["stack"] = "LAMP"
config = webserver.apache(config)

config.conf_dict["database"]["application"] = "mariadb"

# Randomize the shop challenges.
shop = {}

for cid, description, probability, initial_access in CHALLENGES:
    enabled = config.gacha.pull(probability, initial_access)

    shop[cid] = {
        "name": description,
        "enabled": enabled,
        "flag": None
    }

# Guarantee at least one business-logic vulnerability.
if not any(shop[cid]["enabled"] for cid in BUSINESS_LOGIC):
    selected = random.choice(BUSINESS_LOGIC)
    shop[selected]["enabled"] = True

# Generate flags for enabled challenges.
for cid in shop:
    if shop[cid]["enabled"]:
        shop[cid]["flag"] = password.secure_password()
        config.flags.append(shop[cid]["flag"])

# C6 staff password.
# The weak password is also accepted as a flag when C6 is enabled,
# following the agreed project design.
if shop["c6"]["enabled"]:
    staff_password = password.insecure_password()
    config.flags.append(staff_password)
else:
    staff_password = password.secure_password()

# Separate strong passwords for the other accounts.
admin_password = password.secure_password()
vip_password = password.secure_password()

shop_config = {
    "student": "this VM",
    "challenges": shop,
    "staff_password": staff_password,
    "admin_password": admin_password,
    "vip_password": vip_password
}

with open(SHOP_JSON, "w") as config_file:
    json.dump(shop_config, config_file, indent=4)

# Store shop configuration for the checker.
config.conf_dict["shop"] = shop_config

# Install MariaDB and the shop application.
config.install_script += f"""
apt-get install -y mariadb-server
systemctl enable mariadb
systemctl start mariadb

mkdir -p {WEB_ROOT}
cp -a {SHOP_SRC}/. {WEB_ROOT}/
rm -f {WEB_ROOT}/index.html

# Configure the shop's Apache virtual host.
cat > /etc/apache2/sites-available/shop.conf <<'APACHE'
<VirtualHost *:80>
    DocumentRoot /var/www/html

    <Directory /var/www/html>
        AllowOverride All
        Require all granted
        DirectoryIndex home.php index.php
    </Directory>

    ErrorLog ${{APACHE_LOG_DIR}}/shop_error.log
    CustomLog ${{APACHE_LOG_DIR}}/shop_access.log combined
</VirtualHost>
APACHE

a2ensite shop.conf

# Initialize the database.
mysql < {WEB_ROOT}/database/setup_db.sql
mysql sheights < {WEB_ROOT}/database/sheights.sql

# Apply randomized challenge versions, flags and passwords.
php {WEB_ROOT}/tools/apply_challenges.php {SHOP_JSON}

# Remove build-time files that students should not access.
rm -rf {WEB_ROOT}/challenges
rm -rf {WEB_ROOT}/tools
rm -rf {WEB_ROOT}/templates
rm -rf {WEB_ROOT}/database
rm -rf {WEB_ROOT}/randomizer
rm -rf {WEB_ROOT}/.git
rm -f {WEB_ROOT}/.gitignore
rm -f {WEB_ROOT}/README.md

chown -R root:www-data {WEB_ROOT}
chmod -R o-rwx {WEB_ROOT}

systemctl restart mariadb
systemctl restart apache2

rm -rf {SHOP_SRC}
rm -f {SHOP_JSON}
"""

# Generate the standard lab identities.
# The database application must already be set to mariadb.
config = identities.generate_identities(config)

# Standard lab Joker and Vagrant configuration.
config = password.joker(config)
config = environment.change_vagrant_password(config)

# Fail the build if an installation command fails.
config.install_script = "set -e\n" + config.install_script

# Generate the three standard output files.
config.write_configuration()
