# Available Scripts

```bash
composer oe:pest        # Run Pest tests
composer oe:dirty       # Run Pest tests on uncommitted changes
composer oe:coverage    # Run Pest with coverage
composer oe:parallel    # Run Pest in parallel
composer oe:tia         # Run Pest with Test Impact Analysis
composer oe:mutate      # Run Pest mutation testing
composer oe:type        # Type coverage check (min 90%)
composer oe:stan        # PHPStan / Larastan analysis
composer oe:pint        # Format code with Pint
composer oe:pint-check  # Check code style without modifying
composer oe:rector      # Run Rector
composer oe:rector-dry  # Dry-run Rector
composer oe:peck        # Run Peck spell/typo checker
composer oe:profanity   # Profanity check
composer oe:check       # Validate composer.json, platform reqs, audit, outdated
composer oe:health      # Diagnose composer setup, outdated packages, dependency tree
composer oe:test        # Run profanity, type coverage, coverage, Pint, Rector dry-run, Peck, PHPStan
composer oe:ci          # Full CI check
composer lint           # Apply Rector and Pint formatting fixes
composer lint:check     # Check Pint formatting and Rector rules
composer types:check    # Run PHPStan / Larastan static analysis
composer test:type-coverage # Enforce minimum 90% Pest type coverage
composer ci:check       # Alias for oe:ci
composer oe:init        # Initialize package name, namespace, and description
composer oe:init-git    # Initialize git (main + spartan), initial commit, and hooks
composer oe:push-spartan # Run full CI checks and push to spartan
composer oe:sync-spartan-main # Sync spartan dev branch with origin/main and push
composer oe:release      # Run CI, push spartan, merge to main, and release
composer release         # Merge spartan to main and create a tag / GitHub release
```
