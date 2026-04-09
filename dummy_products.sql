INSERT INTO `products` (`category_id`, `brand`, `name`, `slug`, `description`, `price`, `discount_price`, `stock`, `is_featured`, `is_trending`) VALUES
(1, 'Nike', 'Air Max Pulse Future', 'nike-air-max-pulse', 'Step into the future with Air Max Pulse. Featuring an incredibly responsive Max Air unit.', 150.00, NULL, 50, 1, 1),
(1, 'Adidas', 'Ultraboost X Pro', 'adidas-ultraboost-pro', 'Experience epic energy with the lightest Ultraboost ever made.', 190.00, 160.00, 30, 1, 1),
(2, 'Puma', 'RS-X Core Series', 'puma-rs-x-core', 'Bold colours, sharp lines and an extra thick sole.', 120.00, NULL, 45, 1, 1),
(4, 'New Balance', '550 Vintage White', 'nb-550-vintage', 'The original 550 debuted in 1989 and left its mark on basketball courts from coast to coast.', 110.00, NULL, 20, 1, 1),
(1, 'Nike', 'Dunk Low Retro', 'nike-dunk-low-retro', 'Created for the hardwood but taken to the streets.', 115.00, NULL, 15, 0, 1),
(2, 'Nike', 'Air Force 1 Shadow', 'nike-af1-shadow', 'A playful twist on a classic b-ball design.', 130.00, 110.00, 60, 0, 1),
(3, 'Vans', 'Old Skool Pro Classic', 'vans-old-skool-pro', 'The shoe that started it all, now built stronger.', 65.00, NULL, 100, 0, 1),
(4, 'Converse', 'Chuck 70 High Top', 'converse-chuck-70', 'By 1970, the Chuck had evolved to become the pinnacle of function and utility.', 85.00, NULL, 40, 0, 1);

INSERT INTO `product_images` (`product_id`, `image_url`, `is_main`) VALUES
(1, 'https://images.unsplash.com/photo-1605348532760-6753d2c43329?w=800&q=80', 1),
(2, 'https://images.unsplash.com/photo-1515955656352-a1fa3ffcd111?w=800&q=80', 1),
(3, 'https://images.unsplash.com/photo-1608231387042-66d1f73070ea?w=800&q=80', 1),
(4, 'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?w=800&q=80', 1),
(5, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=800&q=80', 1),
(6, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80', 1),
(7, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=800&q=80', 1),
(8, 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=800&q=80', 1);
