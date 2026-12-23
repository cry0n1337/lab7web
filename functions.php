<?php
declare(strict_types=1);

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function read_users(): array {
    $path = __DIR__ . '/../data/users.json';
    if (!is_file($path)) return [];
    $json = file_get_contents($path);
    $users = json_decode($json ?: '[]', true);
    return is_array($users) ? $users : [];
}

function write_users(array $users): bool {
    $path = __DIR__ . '/../data/users.json';
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return false; }
    ftruncate($fp, 0);
    rewind($fp);
    $ok = fwrite($fp, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

function find_user(string $username): ?array {
    foreach (read_users() as $user) {
        if (isset($user['username']) && mb_strtolower_safe((string)$user['username']) === mb_strtolower_safe($username)) return $user;
    }
    return null;
}

function mb_strtolower_safe(string $text): string {
    return function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
}

function current_user(): ?array {
    if (empty($_SESSION['username'])) return null;
    return find_user((string)$_SESSION['username']);
}

function require_auth(): void {
    if (empty($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }
}

function set_last_page(string $page): void {
    if (!in_array($page, ['a.php', 'b.php'], true) || empty($_SESSION['username'])) return;
    $_SESSION['last_page'] = $page;
    $users = read_users();
    foreach ($users as &$user) {
        if (($user['username'] ?? '') === $_SESSION['username']) {
            $user['last_page'] = $page;
            break;
        }
    }
    unset($user);
    write_users($users);
}

function current_style(): string {
    $allowed = ['default', 'dark', 'blue'];
    $style = $_COOKIE['site_style'] ?? 'default';
    return in_array($style, $allowed, true) ? $style : 'default';
}

function russian_form(int $number, array $forms): string {
    $n = abs($number) % 100;
    if ($n >= 11 && $n <= 19) return $forms[2];
    $n %= 10;
    if ($n === 1) return $forms[0];
    if ($n >= 2 && $n <= 4) return $forms[1];
    return $forms[2];
}

function format_russian_time(int $hour, int $minute): string {
    return $hour . ' ' . russian_form($hour, ['час', 'часа', 'часов']) . ' ' .
        $minute . ' ' . russian_form($minute, ['минута', 'минуты', 'минут']);
}

function power_recursive(float|int $value, int $power): float|int {
    if ($power === 0) return 1;
    if ($power < 0) {
        if ($value == 0) throw new InvalidArgumentException('Ноль нельзя возводить в отрицательную степень.');
        return 1 / power_recursive($value, -$power);
    }
    if ($power === 1) return $value;
    return $value * power_recursive($value, $power - 1);
}

function transliterate_ru(string $text): string {
    $map = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo','ж'=>'zh','з'=>'z','и'=>'i','й'=>'y',
        'к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f',
        'х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
        'А'=>'A','Б'=>'B','В'=>'V','Г'=>'G','Д'=>'D','Е'=>'E','Ё'=>'Yo','Ж'=>'Zh','З'=>'Z','И'=>'I','Й'=>'Y',
        'К'=>'K','Л'=>'L','М'=>'M','Н'=>'N','О'=>'O','П'=>'P','Р'=>'R','С'=>'S','Т'=>'T','У'=>'U','Ф'=>'F',
        'Х'=>'H','Ц'=>'Ts','Ч'=>'Ch','Ш'=>'Sh','Щ'=>'Shch','Ъ'=>'','Ы'=>'Y','Ь'=>'','Э'=>'E','Ю'=>'Yu','Я'=>'Ya'
    ];
    return strtr($text, $map);
}

function slug_from_russian(string $text): string {
    $text = transliterate_ru(trim($text));
    $text = preg_replace('/\s+/u', '_', $text) ?? $text;
    $text = preg_replace('/[^A-Za-z0-9_.-]/', '', $text) ?? $text;
    return trim(strtolower($text), '_');
}

function read_group_rows(): array {
    $path = __DIR__ . '/../data/groups.csv';
    if (!is_file($path)) return [];
    $rows = [];
    if (($handle = fopen($path, 'r')) !== false) {
        $header = fgetcsv($handle);
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 5) {
                $rows[] = ['group'=>$row[0], 'surname'=>$row[1], 'name'=>$row[2], 'patronymic'=>$row[3], 'note'=>$row[4] ?? ''];
            }
        }
        fclose($handle);
    }
    return $rows;
}
