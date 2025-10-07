# Cake Scheduler

CLI to generate cake days for employees based on birthday rules.

## Rules (from the task)
- Small cake on the first working day after the employee's birthday.
- Employees get their birthday off (if birthday is on a closed day, next working day is off).
- Office closed on weekends, Christmas Day, Boxing Day and New Year’s Day.
- If two or more cake days coincide → one large cake to share.
- If there is to be cake two days in a row → one large cake on the second day (merge previous).
- The day after each cake is cake‑free; cakes scheduled for that day are postponed to the next working day.
- Never more than one cake a day.

## Requirements
- PHP >= 8.1
- Composer (for PSR-4 autoload)

## Install
```bash
  composer install
```

## Run
```bash
  php bin/cake_days.php employees.txt cake_days.csv [year]
```

`Example usage: ` ```php bin/cake_days.php employees.txt cake_days.csv 2025```

`employees.txt` format (one per line):
```
Steve,1992-10-14
Mary,1989-06-21
```

Output CSV columns:
```
Date,Number of Small Cakes,Number of Large Cakes,Names of people getting cake
```
