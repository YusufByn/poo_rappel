<?php

class Book {

    private ?string $title = null;
    private ?string $author = null;
    private ?int $pagesNumber = null;

    public function __construct(string $title, string $author, int $pagesNumber)
    {
        $this->title = $title;
        $this->author = $author;
        $this->pagesNumber = $pagesNumber;
    }

    /**
     * Get the value of pagesNumber
     */ 
    public function getPagesNumber()
    {
        return $this->pagesNumber;
    }

    /**
     * Set the value of pagesNumber
     *
     * @return  self
     */ 
    public function setPagesNumber($newPagesNumber)
    {
        if ($newPagesNumber > 0) {

        $this->pagesNumber = $newPagesNumber;
        
        }

        return $this;
    }

    /**
     * Get the value of author
     */ 
    public function getAuthor()
    {
        return $this->author;
    }

    /**
     * Set the value of author
     *
     * @return  self
     */ 
    public function setAuthor($newAuthor)
    {
        $this->author = $newAuthor;

        return $this;
    }

    /**
     * Get the value of title
     */ 
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set the value of title
     *
     * @return  self
     */ 
    public function setTitle($newTitle)
    {
        $this->title = $newTitle;

        return $this;
    }

    public function getDescription()
    {
        return '- ' . $this->title . " a été écrit par " . $this->author .
        ' et comporte ' . $this->pagesNumber . ' de pages <br> ';
    }
}

$firstBook = new Book('A Game Of Thrones', 'George R.R martin', 1230);
$secondBook = new Book('A Song Of Ice And Fire', 'George R.R martin', 1100);
$thirdBook = new Book('Fire And Blood', 'George R.R martin', 732);
$fourthBook = new Book('The BlackFyre Rebelion', 'George R.R martin', 436);
$fifthBook = new Book('Battle Of The Trident', 'George R.R martin', 234);
$sixthBook = new Book('Battle of the Bastards', 'George R.R martin', 981);
$seventhBook = new Book('The Winds Of Winter', 'George R.R martin', 1432);

echo "<br><strong>Description des livres :</strong><br>";
echo $firstBook->getDescription();
echo $secondBook->getDescription();
echo $thirdBook->getDescription();
echo $fourthBook->getDescription();
echo $fifthBook->getDescription();
echo $sixthBook->getDescription();
echo $seventhBook->getDescription();