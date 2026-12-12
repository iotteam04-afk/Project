"""
Checks the shop randomisation WITHOUT building a VM.

Runs the lab's shop.py many times with the lab's own Python modules and checks
every run automatically. Takes about a minute.

Usage (from the root of your virtual-machines repository):
    python test_shop_randomization.py            # 1000 runs
    python test_shop_randomization.py 200        # fewer runs
Works on Linux, WSL and Windows (Git Bash).
"""
import collections
import json
import os
import random
import re
import runpy
import shutil
import sys
from pathlib import Path

RUNS = int(sys.argv[1]) if len(sys.argv) > 1 else 1000
REPO = Path(__file__).resolve().parent
PY = REPO / "scripts/programs/suasploitable/data_center/python"
FILES = REPO / "files"
TMP = Path("/tmp")
TMP.mkdir(exist_ok=True)

# shop.py expects these lists in /tmp, as inside the VM
for name in ["500-worst-passwords.txt", "ssh-betterdefaultpasslist.txt"]:
    shutil.copy(FILES / name, TMP / name)
WEAK = {l.strip() for l in open(TMP / "500-worst-passwords.txt") if l.strip()}
os.environ.setdefault("SSH_PASSWORD", "test")
sys.path.insert(0, str(PY))

# Record every gacha pull, so the pity rule can be checked
import gacha
_orig_pull = gacha.Gacha.pull
log = []
def logged_pull(self, prob, isInitialAccess=False):
    result = _orig_pull(self, prob, isInitialAccess)
    if isInitialAccess:
        log.append(result)
    return result
gacha.Gacha.pull = logged_pull

LETTERS20 = re.compile(r"[A-Za-z]{20}")
IDS = ["c1", "c2", "c3", "c4", "c5", "c6"]
errors = collections.Counter()
on = collections.Counter()
combos = collections.Counter()
paths = collections.Counter()
all_flags = []
staff_pws, admin_pws = [], []

def fail(msg):
    errors[msg] += 1

for run in range(RUNS):
    log.clear()
    runpy.run_path(str(PY / "shop.py"), run_name="__main__")

    conf = json.load(open(TMP / "configuration.json"))
    flags_txt = (TMP / "flags.txt").read_text().splitlines()
    script = (TMP / "install_script.sh").read_text()
    apply_in = json.load(open(TMP / "shop_challenges.json"))
    shop = conf.get("shop")
    if not shop:
        fail("configuration.json has no 'shop' section"); continue
    ch = shop["challenges"]

    # --- what apply_challenges.php reads must exist and match configuration.json
    for key in ["challenges", "staff_password", "admin_password", "vip_password", "student"]:
        if key not in apply_in: fail(f"shop_challenges.json is missing '{key}'")
    if apply_in.get("challenges") != ch: fail("shop_challenges.json differs from configuration.json")

    # --- challenge states and flags
    if set(ch) != set(IDS): fail("challenge list is not exactly c1..c6")
    if not any(ch[c]["enabled"] for c in ["c1", "c2", "c3", "c4"]): fail("no business-logic challenge enabled")
    enabled = tuple(c for c in IDS if ch[c]["enabled"])
    combos[enabled] += 1
    for c in IDS:
        if ch[c]["enabled"]:
            on[c] += 1
            f = ch[c]["flag"]
            if not (f and LETTERS20.fullmatch(f)): fail(f"{c} enabled but flag is not 20 letters")
            if f not in flags_txt: fail(f"{c} flag missing from flags.txt")
            all_flags.append(f)
        elif ch[c]["flag"] is not None:
            fail(f"{c} disabled but has a flag")

    # --- passwords
    sp = shop["staff_password"]
    if ch["c6"]["enabled"]:
        if sp not in WEAK: fail("c6 enabled but staff password not from the 500-worst list")
        if sp not in flags_txt: fail("c6 enabled but staff password not in flags.txt")
    elif not LETTERS20.fullmatch(sp): fail("c6 disabled but staff password is not a strong 20-letter password")
    for key in ["admin_password", "vip_password"]:
        if not LETTERS20.fullmatch(shop[key]): fail(f"{key} is not a strong 20-letter password")
    staff_pws.append(sp); admin_pws.append(shop["admin_password"])

    # --- install script
    if "apply_challenges.php" not in script: fail("install_script.sh does not run apply_challenges.php")
    if "shop_challenges.json" not in script: fail("install_script.sh does not pass shop_challenges.json")
    if not re.search(r"rm -rf .*challenges", script): fail("install_script.sh does not delete challenges/")

    # --- pity rule: never 3 initial-access misses in a row
    misses = 0
    for r in log:
        misses = 0 if r else misses + 1
        if misses >= 3: fail("pity rule broken: 3 initial-access misses in a row"); break
    paths[conf.get("number_of_attack_paths")] += 1

# --- across runs
dupes = len(all_flags) - len(set(all_flags))
if dupes: fail(f"{dupes} duplicate flags across runs")
if len(set(admin_pws)) < RUNS: fail("admin password repeated across runs")

print(f"Runs: {RUNS}")
print("Enabled %:      " + ", ".join(f"{c} {100*on[c]/RUNS:.0f}%" for c in IDS))
n = collections.Counter(len(k) for k in combos.elements())
print("Challenges/VM:  " + ", ".join(f"{k}: {n[k]}" for k in sorted(n)))
print(f"Combinations:   {len(combos)} different (60 are possible: 64 minus the 4 without any of c1-c4)")
print("Attack paths:   " + ", ".join(f"{k}: {v}" for k, v in sorted(paths.items(), key=lambda x: int(x[0]))))
print(f"Unique flags:   {len(set(all_flags))} of {len(all_flags)}")
print()
if errors:
    print("PROBLEMS FOUND:")
    for msg, count in errors.most_common():
        print(f"  {count:5d} x {msg}")
    sys.exit(1)
print("ALL CHECKS PASSED")
