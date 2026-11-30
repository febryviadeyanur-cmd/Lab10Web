<?php
/**
 * Class Form - membangun form HTML secara dinamis.
 * Tipe field: text, email, password, date, number, textarea, select, radio, checkbox.
 *
 * addField($name, $label, $type = "text", $options = [], $attrs = [])
 *   $options : pilihan untuk select/radio/checkbox  (value => label)
 *   $attrs   : required (bool), default (nilai awal), placeholder, rows, maxlength
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];
    private $csrf = null;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attrs" => $attrs
        ];
    }

    /** Mengisi ulang nilai field (mis. dari $_POST) agar input tidak hilang saat ada error. */
    public function setValues(array $values) { $this->values = $values; }

    /** Pesan error per field: ['nama' => 'Nama wajib diisi.'] */
    public function setErrors(array $errors) { $this->errors = $errors; }

    /** Token CSRF disisipkan sebagai input hidden. */
    public function setCsrf($token) { $this->csrf = $token; }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    /** Nilai aktif: dari setValues, jika tidak ada dari atribut default. */
    private function value($field)
    {
        if (array_key_exists($field["name"], $this->values)) return $this->values[$field["name"]];
        return $field["attrs"]["default"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    private function common($field)
    {
        $a = $field["attrs"];
        $s = "";
        if (!empty($a["required"]))    $s .= " required";
        if (!empty($a["placeholder"])) $s .= ' placeholder="' . $this->e($a["placeholder"]) . '"';
        if (!empty($a["maxlength"]))   $s .= ' maxlength="' . (int)$a["maxlength"] . '"';
        return $s;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        if ($this->csrf !== null) {
            echo '<input type="hidden" name="csrf" value="' . $this->e($this->csrf) . '">';
        }
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $id   = "f_" . $name;
            $val  = $this->value($field);
            $req  = !empty($field["attrs"]["required"]);

            echo '<tr><td><label for="' . $id . '">' . $this->e($field["label"])
               . ($req ? ' <span class="wajib">*</span>' : '') . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    $rows = (int)($field["attrs"]["rows"] ?? 4);
                    echo '<textarea id="' . $id . '" name="' . $name . '" rows="' . $rows . '"'
                       . $this->common($field) . '>' . $this->e($val) . '</textarea>';
                    break;
                case "select":
                    echo '<select id="' . $id . '" name="' . $name . '"' . $this->common($field) . '>';
                    if ($req) echo '<option value="">-- Pilih --</option>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label class="opsi"><input type="radio" name="' . $name . '" value="'
                           . $this->e($v) . '"' . $chk . ($req ? " required" : "") . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $checked = is_array($val) ? array_map("strval", $val) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        echo '<label class="opsi"><input type="checkbox" name="' . $name . '[]" value="'
                           . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    // Password tidak pernah ditampilkan kembali.
                    echo '<input type="password" id="' . $id . '" name="' . $name . '"' . $this->common($field) . '>';
                    break;
                default: // text, email, date, number
                    echo '<input type="' . $this->e($field["type"]) . '" id="' . $id . '" name="' . $name
                       . '" value="' . $this->e($val) . '"' . $this->common($field) . '>';
            }

            if (isset($this->errors[$field["name"]])) {
                echo '<small class="error">' . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
