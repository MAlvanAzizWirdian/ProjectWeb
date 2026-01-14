SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cart` (`cart_id`, `id_user`, `product_id`, `quantity`) VALUES
(6, 3, 5, 1065),
(7, 3, 9, 1),
(8, 3, 7, 1),
(9, 3, 2, 5),
(10, 5, 3, 2),
(11, 5, 1, 1),
(12, 5, 2, 3),
(13, 3, 1, 140),
(14, 3, 3, 44);


CREATE TABLE `gambar` (
  `id_gambar` char(9) NOT NULL,
  `linkgambar` text DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `gambar` (`id_gambar`, `linkgambar`, `product_id`) VALUES
('g1', 'https://images.unsplash.com/photo-1691862469586-9c7c183b27b7?q=80&w=3387&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 1),
('g10', 'https://plus.unsplash.com/premium_photo-1677100463916-0c8f463d2738?q=80&w=3387&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 10),
('g11', 'https://ichef.bbci.co.uk/food/ic/food_16x9_1600/recipes/fresh_herb_fougasse_70351_16x9.jpg', 11),
('g2', 'https://images.unsplash.com/photo-1620921568790-c1cf8984624c?q=80&w=3474&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 2),
('g3', 'https://www-carolinescooking-com.translate.goog/wp-content/uploads/2020/07/pain-de-campagne-country-bread-photo.jpg?_x_tr_sl=en&_x_tr_tl=id&_x_tr_hl=id&_x_tr_pto=imgs', 3),
('g4', 'https://images.unsplash.com/photo-1681218079567-35aef7c8e7e4?q=80&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 4),
('g5', 'https://images.unsplash.com/photo-1681218424681-b4f8228ecea9?q=80&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 5),
('g6', 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1c/FicellePainFrançais.jpg/500px-FicellePainFrançais.jpg', 6),
('g7', 'https://wheelofbaking.com/wp-content/uploads/baguette-viennoise-0332.jpg', 7),
('g8', 'https://images.unsplash.com/photo-1636727096688-33ea60268318?q=80&w=3540&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 8),
('g9', 'https://plus.unsplash.com/premium_photo-1700028097542-58a84d50dece?q=80&w=3387&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D', 9);

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `tanggal_order` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` (`order_id`, `id_user`, `product_id`, `jumlah`, `total_harga`, `tanggal_order`) VALUES
(1, 1, 8, 1, 21000, '2025-05-19 16:10:28'),
(2, 1, 1, 1, 15000, '2025-05-19 16:10:53'),
(3, 1, 1, 1, 15000, '2025-05-19 16:14:12'),
(4, 1, 3, 3, 60000, '2025-05-19 16:14:32'),
(5, 1, 7, 1, 16000, '2025-05-19 16:15:39'),
(6, 1, 7, 1, 16000, '2025-05-19 16:15:39'),
(7, 1, 1, 2, 30000, '2025-05-19 16:19:19'),
(8, 1, 1, 1, 15000, '2025-05-20 04:01:31'),
(9, 1, 6, 1, 13000, '2025-05-20 04:01:31'),
(10, 3, 1, 3, 45000, '2025-05-23 14:19:12'),
(11, 3, 1, 12, 180000, '2025-05-23 14:20:42'),
(12, 3, 1, 2, 30000, '2025-05-24 11:10:54'),
(13, 3, 3, 3, 60000, '2025-05-24 11:10:54'),
(14, 3, 2, 5, 90000, '2025-05-24 11:10:54');

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`product_id`, `nama_produk`, `harga`, `stok`, `deskripsi`) VALUES
(1, 'Baguette', 15000, 98, 'The baguette is more than just bread. It is a French culinary icon that embodies tradition, simplicity, and art in every piece. With its slender length and crispy crust, the baguette has become a symbol of home, from the morning market in Paris to elegant French dinners. Its name comes from the French word “bâton,” meaning stick—referring to its elongated shape.\n'),
(2, 'Brioche', 18000, 95, 'Soft, rich, and utterly irresistible, brioche is the crown jewel of French baking. With its tender, golden crumb and melt-in-the-mouth texture, brioche blurs the line between bread and pastry. Each slice whispers luxury—lightly sweet, delicately eggy, and infused with the comforting richness of real butter.\n\nWhether enjoyed plain, toasted, or transformed into French toast or gourmet sandwiches, brioche elevates every bite into a moment of indulgence.\nUnlike ordinary loaves, brioche is enriched with eggs, butter, and milk—ingredients that transform a simple dough into something irresistibly soft, slightly sweet, and melt-in-your-mouth tender. Its glossy finish, achieved through an egg wash before baking, gives it a signature golden hue that hints at the richness within.'),
(3, 'Pain de Campagne', 20000, 84, 'Pain de Campagne, or \"country bread,\" is the heart and soul of traditional French baking—a rustic, deeply flavorful loaf that evokes images of stone ovens, rolling countryside, and generations of artisanal craftsmanship. With its crusty exterior, airy crumb, and subtle tang, Pain de Campagne is a timeless staple that nourishes the body and comforts the soul.\n\nMore than just a bread, it is a symbol of heritage. Often baked in large rounds (boules) with a golden, lightly floured crust, this bread was once made weekly by rural families and shared across villages. Today, it remains a cornerstone of French bakeries, loved for its natural ingredients, hearty texture, and versatility at the table.'),
(4, 'Croissant', 17000, 150, 'Golden, buttery, and impossibly flaky—the croissant is more than just a pastry. It is a symbol of Parisian mornings, cozy cafés, and centuries-old baking artistry. With its delicate layers that shatter gently under the bite, the croissant embodies the sophistication and romance of French cuisine in its purest form.\n\nBiting into a well-made croissant is a sensory experience: the crisp, caramelized crust gives way to a soft, honeycombed interior that melts on the tongue. Its subtle sweetness and rich, buttery depth come not from sugar, but from technique—painstaking folds, careful fermentation, and high-quality ingredients.'),
(5, 'Pain au Chocolat', 19000, 130, 'With its delicate layers of golden, flaky pastry wrapped around a core of rich, dark chocolate, Pain au Chocolat is the epitome of French indulgence. Often mistaken as \"just a chocolate croissant,\" this pastry deserves its own spotlight—a perfect union of crispiness and creaminess that transforms a simple treat into a luxurious experience.\n\nFrom its buttery exterior to the moment the warm chocolate begins to melt on your tongue, Pain au Chocolat is a celebration of texture and taste. It’s the kind of pastry that makes morning rituals feel elegant and everyday moments feel indulgent.'),
(6, 'Ficelle', 13000, 109, 'Light, slender, and beautifully crusty, the ficelle (French for “string” or “thread”) is a refined take on the classic French baguette—thinner in size, but just as rich in flavor and character. With its crisp golden crust and soft, airy interior, the ficelle embodies the essence of traditional French breadmaking: simple ingredients elevated by technique, patience, and craft.\n\nWhether served as an appetizer, part of a charcuterie board, or enjoyed on its own with butter and sea salt, the ficelle offers a delicate crunch and chew that make it irresistibly snackable and endlessly versatile.'),
(7, 'Pain Viennois', 16000, 83, 'Delicate, pillowy, and subtly sweet, Pain Viennois—or “Viennese Bread”—is a comforting classic that bridges the world of bread and pastry. With its milk-enriched dough, soft golden crust, and melt-in-your-mouth texture, Pain Viennois offers a gentler, more tender bite than traditional crusty French loaves. Often topped with pearl sugar or lightly slashed in a crisscross pattern, it’s as beautiful to look at as it is satisfying to eat.\n\nPain Viennois isn’t flashy—it’s familiar. It brings back memories of cozy breakfasts, after-school snacks, and warm kitchen tables. Slightly sweet and wonderfully soft, it’s a loaf that feels like a hug.'),
(8, 'Pain aux Noix', 21000, 94, 'Hearty, earthy, and deeply flavorful, Pain aux Noix—French for \"walnut bread\"—is a true celebration of rustic artisan baking. With its golden crust and soft, slightly chewy crumb studded generously with walnuts, this loaf brings together the soul of the French countryside and the richness of toasted nuts in every slice.\n\nIt’s more than just bread—it’s an experience. Each bite reveals the natural sweetness and oiliness of the walnuts, beautifully balanced by the mellow acidity of a long-fermented dough. The result is a loaf that feels both wholesome and indulgent, perfect for slow breakfasts, cozy lunches, or elegant cheese platters.'),
(9, 'Pain aux Céréales', 22000, 85, 'Nutty, hearty, and full of texture, Pain aux Céréales—French for \"multigrain bread\"—is a celebration of nourishment, balance, and natural goodness. With its golden crust scattered with seeds and its moist, open crumb flecked with grains, this bread offers a delightful contrast of flavors and textures in every bite.\n\nFrom the satisfying crunch of sunflower seeds to the subtle chew of oats and flax, Pain aux Céréales is more than just bread—it\s a nourishing experience. Earthy and aromatic, it’s the perfect union of rustic French baking and modern health-conscious sensibilities.'),
(10, 'Challah', 20000, 140, 'Rich in symbolism and flavor, Challah is more than just a beautifully braided loaf—it is a cherished part of Jewish heritage, a centerpiece of family gatherings, and a ritual of love and nourishment. With its glossy, golden crust and soft, airy crumb, challah is instantly recognizable not just for its elegant shape, but for the warmth and meaning it brings to every table it graces.\n\nSlightly sweet, subtly enriched with eggs, and often adorned with sesame or poppy seeds, challah combines the tender comfort of a brioche with the ceremonial presence of something far greater—a bread woven with memory, culture, and care.'),
(11, 'Fougasse', 30000, 100, 'Fougasse is a traditional flatbread from the Provence region of southern France, known for its rustic charm and artisanal appeal. Shaped to resemble a leaf or an ear of wheat, this golden-baked bread is often enriched with aromatic additions such as olives, herbs, cheese, or sun-dried tomatoes.  With a crisp crust and soft, airy interior, Fougasse is perfect as an appetizer, a companion to soups and salads, or served warm with olive oil for dipping. Each loaf is hand-scored to create its distinctive look, making it as beautiful as it is delicious.');


CREATE TABLE `user` (
  `id_user` int(10) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `notelp` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user` (`id_user`, `firstname`, `lastname`, `email`, `notelp`, `username`, `password`, `alamat`, `role`) VALUES
(1, 'asdds', 'wesdf', 'hoshi5134@gmail.com', '019283', 'bintang', '111', '', 'customer'),
(3, 'kkk', 'kkkk', 'hoshi5134@gmail.com', '085722340471', 'iii', 'iii', '', 'customer'),
(4, 'asdsad', 'ggg', 'kkkkk', '02020202', 'kusing', 'kkk', '', 'customer'),
(5, 'asdasdkaka', 'askdakwdakw', 'tiko@gmail.com', '92392932', 'tiko', 'tiko', 'upn', 'customer'),
(6, 'asdasdkaka', 'askdakwdakw', 'tiko@gmail.com', '92392932', 'tiko', 'tiko1', 'upn', 'customer'),
(7, 'tes', 'tes', 'tes@gmail.com', '2032429424020', 'tes', 'tes', 'upntes', 'customer'),
(8, 'asdad', 'sadasd', 'wadssdawd@gmail.com', '239239293932', 'tes', 'tes', 'asdajwdaj', 'customer'),
(10, 'Admin', 'Boulangerie', 'admin@boulangerie.com', '08123456789', 'admin', 'admin123', 'Boulangerie HQ', 'admin'),
(11, 'tes', 'tes', 'tes@gmail.com', '2032429424020', 'tes', 'tes', 'upntes', 'customer');

ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `gambar`
  ADD PRIMARY KEY (`id_gambar`),
  ADD KEY `fk_gambar_produk` (`product_id`);

ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `product_id` (`product_id`);

ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `user`
  MODIFY `id_user` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

ALTER TABLE `gambar`
  ADD CONSTRAINT `fk_gambar_produk` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_id` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;
