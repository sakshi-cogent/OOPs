<?php
class LibraryItems
{
    public $title;
    public $author;
    public $year;
    public function __construct($title, $author, $year)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
    }
}
class Books extends LibraryItems
{
    public $genre;

    public function __construct($title, $author, $year, $genre)
    {
        parent::__construct($title, $author, $year);
        $this->genre = $genre;
    }
    public function showDetails()
    {
        echo "Title: " . $this->title . "</br>";
        echo "Author: " . $this->author . "</br>";
        echo "Year: " . $this->year . "</br>";
        echo "Genre: " . $this->genre . "</br>";
    }
}
class Dvd extends LibraryItems
{
    public $duration;

    public function __construct($title, $author, $year, $duration)
    {
        parent::__construct($title, $author, $year);
        $this->duration = $duration;
    }
    public function showDetails()
    {
        echo "Title: " . $this->title . "</br>";
        echo "Author: " . $this->author . "</br>";
        echo "Year: " . $this->year . "</br>";
        echo "Duration: " . $this->duration . "</br>";
    }
}

$book = new Books("Three Idiot", "Chetan bhgat", 2013, "funny");
$mov = new Dvd("It end with us", "abc", 2024, "1.5 hours");
$book->showDetails();
echo "<br>";
$mov->showDetails();
