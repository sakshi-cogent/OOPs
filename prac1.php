<!-- Create a class with the following:
Properties: $title, $author, $price
Constructor to set all values
Method: getSummary() → returns “Title by Author costs Price”
Add getters/setters using type hints -->

<?php
class Books
{
    public $title;
    public $author;
    public $price;

    public function __construct($title, $author, $price)
    {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }
    public function getSummary()
    {
        echo $this->title . " by " . $this->author . " costs " . $this->price . "<br>";
    }
}
$b1 = new Books("b1", "abc", 100);
$b2 = new Books("b2", "xyz", 150);
$b3 = new Books("b3", "mno", 190);

$b1->getSummary();
$b2->getSummary();
$b3->getSummary();
?>