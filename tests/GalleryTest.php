<?php
use PHPUnit\Framework\TestCase;

class GalleryTest extends TestCase
{
    private $pdo;
    
    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec("CREATE TABLE gallery (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title VARCHAR(255),
            image VARCHAR(255) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }
    
    public function testAddGalleryItem()
    {
        $stmt = $this->pdo->prepare("INSERT INTO gallery (title, image, description) VALUES (?, ?, ?)");
        $result = $stmt->execute(['Test Image', 'test.jpg', 'Test Description']);
        
        $this->assertTrue($result);
        $this->assertEquals(1, $this->pdo->lastInsertId());
    }
    
    public function testAddGalleryItemWithoutTitle()
    {
        $stmt = $this->pdo->prepare("INSERT INTO gallery (image, description) VALUES (?, ?)");
        $result = $stmt->execute(['test.jpg', 'Test Description']);
        
        $this->assertTrue($result);
    }
    
    public function testDeleteGalleryItem()
    {
        $this->pdo->exec("INSERT INTO gallery (image) VALUES ('test.jpg')");
        
        $stmt = $this->pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $result = $stmt->execute([1]);
        
        $this->assertTrue($result);
        $this->assertEquals(1, $stmt->rowCount());
    }
}
?>