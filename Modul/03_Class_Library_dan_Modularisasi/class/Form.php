<?php
// Versi awal class Form: hanya field text. Dikembangkan di folder 04.
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label)
    {
        $this->fields[] = ["name" => $name, "label" => $label];
    }

    public function displayForm()
    {
        echo '<form action="' . htmlspecialchars($this->action, ENT_QUOTES, "UTF-8") . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            echo '<tr><td><label>' . htmlspecialchars($field["label"], ENT_QUOTES, "UTF-8") . '</label></td>';
            echo '<td><input type="text" name="' . htmlspecialchars($field["name"], ENT_QUOTES, "UTF-8") . '"></td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . htmlspecialchars($this->submit, ENT_QUOTES, "UTF-8") . '</button></td></tr>';
        echo '</table></form>';
    }
}
