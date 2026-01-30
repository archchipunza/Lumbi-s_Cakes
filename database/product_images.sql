-- Create product_images table
CREATE TABLE product_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    display_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Add sample data (migrate existing images)
INSERT INTO product_images (product_id, image_url, display_order)
SELECT id, image_url, 0 FROM products WHERE image_url IS NOT NULL;

-- Add additional sample images
INSERT INTO product_images (product_id, image_url, display_order) VALUES
(1, '/assets/images/cakes/chocolate-2.jpg', 1),
(1, '/assets/images/cakes/chocolate-3.jpg', 2),
(2, '/assets/images/cakes/vanilla-2.jpg', 1),
(2, '/assets/images/cakes/vanilla-3.jpg', 2),
(3, '/assets/images/cakes/red-velvet-2.jpg', 1),
(3, '/assets/images/cakes/red-velvet-3.jpg', 2),
(4, '/assets/images/cakes/strawberry-2.jpg', 1),
(4, '/assets/images/cakes/strawberry-3.jpg', 2),
(5, '/assets/images/cakes/custom-birthday-2.jpg', 1),
(5, '/assets/images/cakes/custom-birthday-3.jpg', 2);
