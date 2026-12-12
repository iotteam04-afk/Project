
#!/bin/bash
set -e

# Set the lab hostname.
echo "127.0.0.1 suaseclab.de" >> /etc/hosts

# Install the standard Joker functionality.
cp /tmp/joker.sh /opt
chmod 777 /opt/joker.sh
(crontab -l 2>/dev/null; echo "0 6 * * * sudo /opt/joker.sh") | crontab -

# Generate shop configuration and installation script.
chmod a+x /tmp/shop.py
python3 /tmp/shop.py

# Install and configure the shop.
bash /tmp/install_script.sh
