<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $values = [];
    private $errors = [];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: ['required' => true, 'default' => 'nilai']
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "number"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attr" => $attr
        ];
    }

    // Isi ulang form (data lama / data dari database)
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    // Pesan error per field: ['judul' => 'Judul wajib diisi']
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $rawName = $field["name"];
            $name = $this->e($rawName);
            $type = $field["type"];
            $attr = $field["attr"];
            $req = !empty($attr["required"]);
            $reqAttr = $req ? ' required' : '';
            $val = $this->values[$rawName] ?? ($attr["default"] ?? ($type === "checkbox" ? [] : ""));

            echo '<tr><td><label>' . $this->e($field["label"]) . ($req ? ' *' : '')
                . '</label></td><td>';

            switch ($type) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4" cols="40"' . $reqAttr . '>'
                        . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $reqAttr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $reqAttr . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $vals = array_map('strval', (array)$val);
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $vals, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $reqAttr . '>';
                    break;

                default: // text, date, email, number
                    echo '<input type="' . $type . '" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $reqAttr . '>';
            }

            if (isset($this->errors[$rawName])) {
                echo '<br><small style="color:red">' . $this->e($this->errors[$rawName]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
