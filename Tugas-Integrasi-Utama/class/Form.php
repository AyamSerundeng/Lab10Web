<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $hasFile = false;

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $default = "")
    {
        $allowed = ["text", "number", "textarea", "select", "radio", "checkbox", "password", "date", "file"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        if ($type === "file") {
            $this->hasFile = true;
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
        $enctype = $this->hasFile ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . ' class="form-box">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $requiredAttr = $field["required"] ? ' required' : '';
            $default = $field["default"];

            echo '<div class="form-group">';
            echo '<label for="' . $name . '">' . $this->e($field["label"]) . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="' . $name . '" name="' . $name . '" rows="4"' . $requiredAttr . '>' . $this->e($default) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="' . $name . '" name="' . $name . '"' . $requiredAttr . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$default) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "file":
                    echo '<input id="' . $name . '" type="file" name="' . $name . '" accept="image/*"' . $requiredAttr . '>';
                    break;

                case "number":
                    echo '<input id="' . $name . '" type="number" name="' . $name . '" value="' . $this->e($default) . '"' . $requiredAttr . '>';
                    break;

                default:
                    echo '<input id="' . $name . '" type="' . $this->e($field["type"]) . '" name="' . $name . '" value="' . $this->e($default) . '"' . $requiredAttr . '>';
            }

            echo '</div>';
        }

        echo '<div class="form-actions">';
        echo '<button type="submit" class="btn btn-primary">' . $this->e($this->submit) . '</button>';
        echo '</div>';
        echo '</form>';
    }
}
?>