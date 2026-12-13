# Solvability checker

`check_shop.py` verifies that a built sHeights exam VM is fair: every challenge
that is switched **on** must give up its flag, and every challenge that is
**off** must stay closed. It does this by running the real exploits against a
live shop, the same way a student (or the Kali test) would.

## Requirements

- Python 3
- `requests` (`pip install requests`) — already present on Kali
- The C6 brute force needs a password list. By default it uses
  `files/500-worst-passwords.txt` (the list the build picks the weak staff
  password from). Pass `--wordlist` to point elsewhere.

## Usage

Judge a VM against its build config (the file `shop.py` writes):

```
python checker/check_shop.py --url http://<vm-ip>/ --config shop_challenges.json
```

`configuration.json` works too — the checker reads its `shop` section.

Discovery mode, with no config, just lists the flags an attacker can reach:

```
python checker/check_shop.py --url http://<vm-ip>/
```

Options: `--wordlist <file>` for C6, `--timeout <seconds>` per request.

## Output and exit code

Verdict mode prints one line per challenge and a summary:

```
c1  price manipulation         ON  PASS  flag reached
c2  negative quantity          OFF PASS  closed
...
ALL CHECKS PASSED
```

- Exit code `0`: every challenge behaved correctly.
- Exit code `1`: at least one challenge failed (an on challenge gave no flag or
  the wrong flag, or an off challenge leaked one). Suitable for a build pipeline.

Discovery mode always exits `0`; it reports, it does not judge.

## What each check does

| Challenge | Exploit the checker runs | Flag source |
|-----------|--------------------------|-------------|
| c1 | Add to cart with a tampered price | "bonus code" message |
| c2 | Add to cart with a negative quantity | "bonus code" message |
| c3 | View another customer's order by id | "Gift message" on the order page |
| c4 | Use the `WELCOME500` coupon twice on one account | "bonus code" on the order |
| c5 | UNION SQL injection in the member login, then read the vip note | vip note on `account.php` |
| c6 | Brute-force `staff@example.com` from the password list | "Staff note" on the dashboard |

## Important

- The checker **changes the target**: it registers throwaway members
  (`chk-*@check.local`) and places test orders. Run it only against a
  disposable exam VM, never a shop whose data matters.
- It compares each retrieved flag to the value in the config, so it does not
  assume any particular flag format — whatever the build wrote is what it
  expects.
