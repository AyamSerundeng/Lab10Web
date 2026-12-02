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

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => (bool)$required,
            "default" => $default
        ];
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
            $name = $this->e($field["name"]);
            $requiredAttr = $field["required"] ? ' required' : '';
            $default = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $requiredAttr . '>' . $this->e($default) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $requiredAttr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$default) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$default) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $requiredAttr . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    // HTML5 required on grouped checkboxes forces every box to be checked.
                    $defaultValues = is_array($default) ? array_map('strval', $default) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $defaultValues, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $requiredAttr . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($default) . '"' . $requiredAttr . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($default) . '"' . $requiredAttr . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>