<?php
// Program enhancement tests. Run from the repository root:
// php tests/test_future_value_inline.php

$root = dirname(__DIR__);
$indexPath = $root . '/index.php';
$indexSource = file_get_contents($indexPath);

function assertTrue(bool $condition, string $message): void {
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}
function requestPage(string $url, array $post): string {
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($post),
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ];
    $result = file_get_contents($url, false, stream_context_create($options));
    if ($result === false) {
        throw new RuntimeException('Could not connect to the PHP application. Is the test server running?');
    }
    return $result;
}
function check(string $name, bool $condition): void {
    assertTrue($condition, $name);
    echo "PASS: {$name}\n";
}

$baseUrl = getenv('APP_URL') ?: 'http://127.0.0.1:8080';

// Static check: the form posts back to the same page.
check('Form submits to index.php', preg_match('/<form\b[^>]*action=["\']index\.php["\'][^>]*method=["\']post["\']/i', $indexSource) === 1
    || preg_match('/<form\b(?=[^>]*method=["\']post["\'])(?=[^>]*action=["\']index\.php["\'])[^>]*>/i', $indexSource) === 1);

$html = requestPage($baseUrl . '/index.php', [
    'investment' => '100',
    'interest_rate' => '5',
    'years' => '10'
]);
check('Valid calculation displays result on same page', strpos($html, 'Future Value:') !== false);
check('Valid calculation displays expected future value $162.89', strpos($html, '$162.89') !== false);
check('Form remains visible with results', stripos($html, '<form') !== false && stripos($html, 'Future Value:') !== false);
check('Investment textbox is cleared after calculation', preg_match('/name=["\']investment["\'][^>]*value=["\']\s*["\']/i', $html) === 1);
check('Interest rate textbox is cleared after calculation', preg_match('/name=["\']interest_rate["\'][^>]*value=["\']\s*["\']/i', $html) === 1);
check('Years textbox is cleared after calculation', preg_match('/name=["\']years["\'][^>]*value=["\']\s*["\']/i', $html) === 1);
check('Current date is displayed in dd/mm/yyyy format',
    preg_match('/This calculation was done on \d{2}\/\d{2}\/\d{4}\./', strip_tags($html)) === 1);

$html = requestPage($baseUrl . '/index.php', [
    'investment' => '1000',
    'interest_rate' => '10',
    'years' => '2'
]);
check('Second valid calculation is correct ($1,210.00)', strpos($html, '$1,210.00') !== false);

$invalidCases = [
    [['investment' => '', 'interest_rate' => '5', 'years' => '10'], 'Investment is a required field.'],
    [['investment' => 'abc', 'interest_rate' => '5', 'years' => '10'], 'Investment must be a valid number.'],
    [['investment' => '0', 'interest_rate' => '5', 'years' => '10'], 'Investment must be greater than zero.'],
    [['investment' => '100', 'interest_rate' => '', 'years' => '10'], 'Interest rate is a required field.'],
    [['investment' => '100', 'interest_rate' => '15.1', 'years' => '10'], 'Rate must be greater than zero and less than or equal to 15.'],
    [['investment' => '100', 'interest_rate' => '5', 'years' => ''], 'Years is a required field.'],
    [['investment' => '100', 'interest_rate' => '5', 'years' => '51'], 'Years must be greater than zero and less than or equal to 50.'],
];

foreach ($invalidCases as $i => [$post, $message]) {
    $html = requestPage($baseUrl . '/index.php', $post);
    check('Invalid input case ' . ($i + 1) . ' displays correct error', strpos($html, $message) !== false);
}

$html = requestPage($baseUrl . '/index.php', [
    'investment' => '100',
    'interest_rate' => '16',
    'years' => '10'
]);
check('Invalid calculation retains investment value', preg_match('/name=["\']investment["\'][^>]*value=["\']100["\']/i', $html) === 1);
check('Invalid calculation retains interest rate value', preg_match('/name=["\']interest_rate["\'][^>]*value=["\']16["\']/i', $html) === 1);
check('Invalid calculation retains years value', preg_match('/name=["\']years["\'][^>]*value=["\']10["\']/i', $html) === 1);

echo "\nAll Future Value inline enhancement tests passed.\n";
