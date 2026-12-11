INSERT IGNORE INTO categories (id, name, description) VALUES
 (1,'Matcha','Teh hijau bubuk dengan rasa umami.'),
 (2,'Teh Hitam','Seduhan teh hitam dingin.'),
 (3,'Teh Hijau','Teh hijau seduh dengan rasa ringan.'),
 (4,'Racikan Teh','Racikan teh sangrai dan teh bunga.');

INSERT IGNORE INTO menu_items (id,category_id,name,description,price,image,active) VALUES
 (1,1,'Iced Matcha Latte','Matcha yang dikocok bersama susu segar, disajikan dingin.',29000,'tea1.webp',1),
 (2,2,'Black Lemon Tea','Teh hitam dingin dengan perasan dan irisan lemon.',22000,'tea2.webp',1),
 (3,3,'Sencha Cold Brew','Teh hijau sencha seduh dingin dengan rasa vegetal yang ringan.',24000,'tea3.webp',1),
 (4,4,'Hojicha Latte','Teh hijau sangrai dengan susu segar dan aroma kacang panggang.',29000,'tea4.webp',1),
 (5,1,'Strawberry Matcha','Matcha, susu segar, dan purée stroberi dalam satu gelas.',33000,'tea5.webp',1),
 (6,4,'Iced Jasmine Tea','Seduhan teh melati dingin dengan aroma bunga yang lembut.',20000,'tea6.webp',1);
