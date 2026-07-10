<?php

namespace App\Services;

use RuntimeException;

class CodeRunner
{
    private int $timeout = 10;
    private int $maxOutputBytes = 65536;

    public function run(string $language, string $code, array $testCases): array
    {
        // For languages that can't be executed directly, use string-based checking
        if (in_array($language, ['html', 'css', 'jsx', 'sql', 'bash', 'xml', 'json', 'yaml', 'markdown', 'text'])) {
            return $this->runCheckOnly($code, $testCases);
        }

        return match ($language) {
            'php' => $this->runPhp($code, $testCases),
            'javascript', 'js', 'node' => $this->runJs($code, $testCases),
            'python', 'python3' => $this->runPython($code, $testCases),
            default => throw new RuntimeException("Unsupported language: {$language}"),
        };
    }

    /**
     * Run string-based checks for languages that can't be executed
     * (html, css, sql, bash, jsx, etc.)
     */
    private function runCheckOnly(string $code, array $testCases): array
    {
        $results = [];
        $allPassed = true;

        foreach ($testCases as $index => $test) {
            $function = $test['function'] ?? 'check';
            $args = $test['args'] ?? [];
            $expected = $test['expected'] ?? false;
            $passed = false;

            if ($function === 'check') {
                // Check if the code contains the expected string
                $searchString = $args[0] ?? '';
                $found = $searchString !== '' && stripos($code, $searchString) !== false;
                $passed = $found === (bool)$expected;

                $error = null;
                if (!$passed) {
                    $error = $found
                        ? "Code contains unexpected pattern: {$searchString}"
                        : "Code does not contain expected pattern: {$searchString}";
                }

                $results[] = [
                    'test' => $test['name'] ?? 'Test ' . ($index + 1),
                    'passed' => $passed,
                    'expected' => $expected,
                    'actual' => $passed ? $expected : null,
                    'error' => $error,
                ];
            } else {
                $results[] = [
                    'test' => $test['name'] ?? 'Test ' . ($index + 1),
                    'passed' => false,
                    'expected' => $expected,
                    'actual' => null,
                    'error' => "Unknown check function: {$function}",
                ];
            }

            if (!$passed) $allPassed = false;
        }

        return ['passed' => $allPassed, 'tests' => $results];
    }

    private function runPhp(string $code, array $testCases): array
    {
        $results = [];
        $allPassed = true;

        foreach ($testCases as $index => $test) {
            $testCode = $this->buildPhpTest($code, $test);
            $tmpFile = tempnam(sys_get_temp_dir(), 'php_ex_');
            file_put_contents($tmpFile, $testCode);
            $output = $this->execCommand('php', ['-d', 'disable_functions=exec,passthru,shell_exec,system,proc_open,popen,pcntl_exec', $tmpFile]);
            @unlink($tmpFile);

            $passed = $output['exit_code'] === 0 && trim($output['stdout']) === 'PASS';
            $results[] = [
                'test' => $test['name'] ?? "Test " . ($index + 1),
                'passed' => $passed,
                'expected' => $test['expected'] ?? null,
                'actual' => $output['stdout'] !== 'PASS' ? trim($output['stdout']) : null,
                'error' => !$passed && $output['stderr'] ? trim($output['stderr']) : null,
            ];

            if (!$passed) $allPassed = false;
        }

        return ['passed' => $allPassed, 'tests' => $results];
    }

    private function buildPhpTest(string $code, array $test): string
    {
        $functionName = $test['function'] ?? 'solve';
        $args = $test['args'] ?? [];
        $expected = $test['expected'] ?? null;

        $argsJson = json_encode($args);
        $expectedJson = json_encode($expected);

        // Strip PHP opening tag — we add it back at the top of the file
        $code = preg_replace('/^\s*<\?php\s*/', '', $code);

        return "<?php\n{$code}\n\n\$args = json_decode('{$argsJson}', true);\n\$expected = json_decode('{$expectedJson}', true);\n\$result = {$functionName}(...\$args);\nif (\$result === \$expected) {\n    echo 'PASS';\n} else {\n    echo 'FAIL: expected ' . var_export(\$expected, true) . ', got ' . var_export(\$result, true);\n}\n";
    }

    private function runJs(string $code, array $testCases): array
    {
        $results = [];
        $allPassed = true;

        foreach ($testCases as $index => $test) {
            $testCode = $this->buildJsTest($code, $test);
            $tmpFile = tempnam(sys_get_temp_dir(), 'js_ex_');
            file_put_contents($tmpFile, $testCode);
            $output = $this->execCommand('node', ['--max-old-space-size=64', $tmpFile]);
            @unlink($tmpFile);

            $passed = $output['exit_code'] === 0 && trim($output['stdout']) === 'PASS';
            $results[] = [
                'test' => $test['name'] ?? "Test " . ($index + 1),
                'passed' => $passed,
                'expected' => $test['expected'] ?? null,
                'actual' => $output['stdout'] !== 'PASS' ? trim($output['stdout']) : null,
                'error' => !$passed && $output['stderr'] ? trim($output['stderr']) : null,
            ];

            if (!$passed) $allPassed = false;
        }

        return ['passed' => $allPassed, 'tests' => $results];
    }

    private function buildJsTest(string $code, array $test): string
    {
        $functionName = $test['function'] ?? 'solve';
        $args = $test['args'] ?? [];
        $expected = $test['expected'] ?? null;

        $argsJson = json_encode($args);
        $expectedJson = json_encode($expected);

        return <<<JS
{$code}

const result = {$functionName}(...{$argsJson});
const expected = {$expectedJson};
if (JSON.stringify(result) === JSON.stringify(expected)) {
    console.log('PASS');
} else {
    console.log('FAIL: expected ' + JSON.stringify(expected) + ', got ' + JSON.stringify(result));
    process.exit(1);
}
JS;
    }

    private function runPython(string $code, array $testCases): array
    {
        $results = [];
        $allPassed = true;

        foreach ($testCases as $index => $test) {
            $testCode = $this->buildPythonTest($code, $test);
            $tmpFile = tempnam(sys_get_temp_dir(), 'py_ex_');
            file_put_contents($tmpFile, $testCode);
            $output = $this->execCommand('python3', [$tmpFile]);
            @unlink($tmpFile);

            $passed = $output['exit_code'] === 0 && trim($output['stdout']) === 'PASS';
            $results[] = [
                'test' => $test['name'] ?? "Test " . ($index + 1),
                'passed' => $passed,
                'expected' => $test['expected'] ?? null,
                'actual' => $output['stdout'] !== 'PASS' ? trim($output['stdout']) : null,
                'error' => !$passed && $output['stderr'] ? trim($output['stderr']) : null,
            ];

            if (!$passed) $allPassed = false;
        }

        return ['passed' => $allPassed, 'tests' => $results];
    }

    private function buildPythonTest(string $code, array $test): string
    {
        $functionName = $test['function'] ?? 'solve';
        $args = $test['args'] ?? [];
        $expected = $test['expected'] ?? null;

        $argsJson = json_encode($args);
        $expectedJson = json_encode($expected);

        return <<<PYTHON
import json

{$code}

args = json.loads('{$argsJson}')
expected = json.loads('{$expectedJson}')
result = {$functionName}(*args)
if result == expected:
    print('PASS')
else:
    print(f'FAIL: expected {{expected!r}}, got {{result!r}}')
PYTHON;
    }

    private function execCommand(string $cmd, array $args = []): array
    {
        $fullCmd = escapeshellcmd($cmd) . ' ' . implode(' ', array_map('escapeshellarg', $args));

        $output = [];
        $returnCode = 0;
        exec($fullCmd . ' 2>&1', $output, $returnCode);

        $stdout = implode("\n", $output);
        $stderr = '';

        // exec merges stderr into stdout with 2>&1, so split them if needed
        if ($returnCode !== 0 && !empty($stdout)) {
            // Keep all output in stdout for simplicity
        }

        // Truncate long output
        if (strlen($stdout) > $this->maxOutputBytes) {
            $stdout = substr($stdout, 0, $this->maxOutputBytes) . "\n... (truncated)";
        }

        return [
            'exit_code' => $returnCode,
            'stdout' => $stdout,
            'stderr' => $stderr,
        ];
    }
}
