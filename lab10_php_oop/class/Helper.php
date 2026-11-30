<?php
/**
 * Class Helper - fungsi bantu statis: escape HTML, URL, redirect, flash message, CSRF.
 */
class Helper
{
    public static function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    /** Folder dasar aplikasi, mis. "/lab10_php_oop" (dibaca dari lokasi index.php). */
    public static function base()
    {
        $dir = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
        return rtrim($dir, "/");
    }

    /** URL halaman berdasarkan route, mis. url("artikel/tambah"). */
    public static function url($route = "artikel/index", array $params = [])
    {
        $u = self::base() . "/" . ltrim($route, "/");
        return $params ? $u . "?" . http_build_query($params) : $u;
    }

    public static function asset($path)
    {
        return self::base() . "/assets/" . ltrim($path, "/");
    }

    public static function redirect($route, array $params = [])
    {
        header("Location: " . self::url($route, $params));
        exit;
    }

    public static function setFlash($tipe, $pesan)
    {
        $_SESSION["flash"] = ["tipe" => $tipe, "pesan" => $pesan];
    }

    public static function getFlash()
    {
        $f = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);
        return $f;
    }

    public static function csrfToken()
    {
        if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
        return $_SESSION["csrf"];
    }

    public static function csrfValid()
    {
        $kirim = $_POST["csrf"] ?? "";
        return is_string($kirim) && hash_equals(self::csrfToken(), $kirim);
    }

    public static function csrfField()
    {
        return '<input type="hidden" name="csrf" value="' . self::e(self::csrfToken()) . '">';
    }

    /** Ambil string dari $_POST (trim); selain string dianggap kosong. */
    public static function post($key)
    {
        $v = $_POST[$key] ?? "";
        return is_string($v) ? trim($v) : "";
    }

    /** id integer positif dari $_GET/$_POST, atau null jika tidak valid. */
    public static function intParam($source, $key)
    {
        $id = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        return $id === false ? null : $id;
    }
}
?>
