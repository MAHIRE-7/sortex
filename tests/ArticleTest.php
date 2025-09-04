<?php
use PHPUnit\Framework\TestCase;

class ArticleTest extends TestCase
{
    private $pdo;
    
    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec("CREATE TABLE articles (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            image VARCHAR(255),
            author VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }
    
    public function testAddArticle()
    {
        $stmt = $this->pdo->prepare("INSERT INTO articles (title, content, author) VALUES (?, ?, ?)");
        $result = $stmt->execute(['Test Title', 'Test Content', 'Test Author']);
        
        $this->assertTrue($result);
        $this->assertEquals(1, $this->pdo->lastInsertId());
    }
    
    public function testDeleteArticle()
    {
        $this->pdo->exec("INSERT INTO articles (title, content, author) VALUES ('Test', 'Content', 'Author')");
        
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = ?");
        $result = $stmt->execute([1]);
        
        $this->assertTrue($result);
        $this->assertEquals(1, $stmt->rowCount());
    }
    
    public function testGetArticles()
    {
        $this->pdo->exec("INSERT INTO articles (title, content, author) VALUES ('Title1', 'Content1', 'Author1')");
        $this->pdo->exec("INSERT INTO articles (title, content, author) VALUES ('Title2', 'Content2', 'Author2')");
        
        $stmt = $this->pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $articles);
        $this->assertEquals('Title2', $articles[0]['title']);
    }
}
?>