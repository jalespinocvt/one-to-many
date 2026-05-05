<?php
class Restaurant {
    public $id;
    public $name;
    public $location;
    public $contact;

    public function __construct($name, $location, $contact) {
        $this->name = $name;
        $this->location = $location;
        $this->contact = $contact;
    }
}
?>
