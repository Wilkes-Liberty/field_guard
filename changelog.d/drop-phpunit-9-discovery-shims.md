---
section: Changed
---
Drop PHPUnit 9 `@group` and `@runTestsInSeparateProcesses` annotations from
kernel and unit tests, including Field Guard MCP. Discovery uses the PHPUnit
10+ attributes the tests already declare. Remove the PHPUnit 9 phpstan ignore
for the Attributes namespace. Test behavior is unchanged.
