<?php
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

    // $attrs: ["required" => true, "value" => nilai default/awal, "help" => teks bantuan]
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file", "hidden"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => !empty($attrs["required"]),
            "value"    => $attrs["value"] ?? null,
            "help"     => $attrs["help"] ?? null,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    // Apakah opsi $v termasuk nilai terpilih/default (string atau array)
    private function isSelected($default, $v)
    {
        if ($default === null) {
            return false;
        }
        if (is_array($default)) {
            return in_array((string) $v, array_map('strval', $default), true);
        }
        return (string) $default === (string) $v;
    }

    private function hasFile()
    {
        foreach ($this->fields as $field) {
            if ($field["type"] === "file") {
                return true;
            }
        }
        return false;
    }

    public function displayForm()
    {
        $enctype = $this->hasFile() ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';

        // Field hidden dicetak di luar tabel
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") {
                echo '<input type="hidden" name="' . $this->e($field["name"])
                    . '" value="' . $this->e($field["value"]) . '">';
            }
        }

        echo '<table>';
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") {
                continue;
            }

            $name  = $this->e($field["name"]);
            $req   = $field["required"] ? ' required' : '';
            $mark  = $field["required"] ? ' <span class="wajib">*</span>' : '';
            $value = $field["value"];

            echo '<tr><td><label>' . $this->e($field["label"]) . $mark . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = $this->isSelected($value, $v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isSelected($value, $v) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isSelected($value, $v) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
            }

            if (!empty($field["help"])) {
                echo '<br><small>' . $this->e($field["help"]) . '</small>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
