<?php

return [
    'products' => [
        [
            'product_id' => 1,
            'product_name' => 'Entremets Rose',
            'category_id' => 1,
            'description' => <<<'HTML'
<p>Một chiếc entremets tựa như đoá hồng nở trong nắng sớm — nhẹ nhàng, tinh khôi và ngọt ngào theo cách riêng. Entremets Rose là sự hòa quyện giữa vải thiều mọng nước, mâm xôi chua thanh, phô mai trắng béo mịn và hương hoa hồng phảng phất, tạo nên cảm giác trong trẻo, nữ tính và đầy tinh tế.</p>
HTML,
            'price' => 650000,
            'original_price' => 750000,
            'quantity' => 15,
            'status' => 'available',
            'image_url' => 'assets/images/entremets-rose.jpg',
            'weight' => 500,
            'shelf_life' => 3,
            'is_featured' => true,
            'short_intro' => '<b>Hoa hồng – Vải thiều – Mâm xôi – Phô mai trắng</b>',
            'short_paragraph' => 'Chiếc entremets nhẹ như một khúc nhạc Pháp, hòa quyện hương hoa hồng thanh thoát, vải thiều ngọt mát, mâm xôi chua nhẹ và mousse phô mai trắng béo mềm.',
            'structure' => <<<'HTML'
<ul><li><b>Lớp 1 – Biscuit Madeleine Framboise:</b> Cốt bánh mềm nhẹ, thấm vị chua thanh tự nhiên từ mâm xôi tươi.</li><li><b>Lớp 2 – Confit Framboise:</b> Mứt mâm xôi cô đặc nấu chậm, giữ trọn vị chua ngọt tươi mới.</li><li><b>Lớp 3 – Crémeux Litchi Rose:</b> Nhân kem vải thiều hòa cùng hương hoa hồng – mềm mịn, thanh tao và thơm dịu.</li><li><b>Lớp 4 – Mousse Fromage Blanc:</b> Lớp mousse phô mai trắng mịn như mây, mang vị béo nhẹ và cảm giác tan ngay nơi đầu lưỡi.</li><li><b>Lớp 5 – Shortbread:</b> Đế bánh bơ giòn tan, tạo điểm nhấn hài hòa cho tổng thể.</li></ul><p>Trang trí bằng hoa edible, mâm xôi tươi và lớp xịt nhung trắng (velours) — tinh khôi, thanh lịch.</p>
HTML,
            'usage' => <<<'HTML'
<ul class="no-dot"><li>Bảo quản bánh trong hộp kín, giữ ở ngăn mát tủ lạnh (2–6°C).</li><li>Tránh để bánh tiếp xúc trực tiếp với ánh nắng hoặc nhiệt độ phòng quá lâu.</li><li>Bánh ngon nhất khi dùng trong vòng 24 giờ kể từ lúc nhận.</li><li>Nên dùng muỗng lạnh để cảm nhận rõ từng tầng hương vị – mềm, mịn và tan chảy tinh tế.</li></ul>
HTML,
            'bonus' => <<<'HTML'
<ul class="no-dot"><li>Bộ dao, muỗng và dĩa gỗ mang phong cách thủ công, tinh tế.</li><li>Hộp nến nhỏ để bạn dễ dàng biến chiếc bánh thành món quà hoặc điểm nhấn cho những dịp đặc biệt.</li><li>Thiệp cảm ơn La Cuisine Ngọt – gửi gắm lời chúc ngọt ngào kèm thông điệp từ trái tim.</li></ul>
HTML,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 2,
            'product_name' => 'Lime and Basil Entremets',
            'category_id' => 1,
            'description' => <<<'HTML'
<p>Bánh Entremets Chanh – Húng Quế là sự hòa quyện hoàn hảo giữa vị chua dịu của chanh xanh tươi và hương thơm thanh khiết của lá húng quế. Lớp mousse chanh mịn màng, vừa tươi vừa nhẹ, được điểm xuyết bằng những lá húng quế nghiền nhẹ, tạo cảm giác tươi mới và thanh thoát.</p>
HTML,
            'price' => 600000,
            'original_price' => 680000,
            'quantity' => 12,
            'status' => 'available',
            'image_url' => 'assets/images/lime-and-basil-entremets.jpg',
            'weight' => 500,
            'shelf_life' => 3,
            'is_featured' => true,
            'short_intro' => '<b>Chanh, Húng Quế và Kem Tươi</b>',
            'short_paragraph' => 'Chiếc entremets mang sắc xanh ngọc thạch quyến rũ, là bản hòa tấu bất ngờ giữa vị chua sáng rỡ của chanh xanh và hương thơm ấm áp của húng quế.',
            'structure' => <<<'HTML'
<ul><li><b>Lớp 1 – Biscuit Sablé:</b> Đế bơ giòn rụm, tạo độ tương phản hoàn hảo.</li><li><b>Lớp 2 – Crèmeux Citron Vert:</b> Nhân kem chua dịu, đậm đặc.</li><li><b>Lớp 3 – Mousse Basilic:</b> Lớp mousse nhẹ, thấm hương húng quế.</li><li><b>Lớp 4 – Gelée chanh:</b> Lớp gelée mỏng, tăng độ tươi mới.</li><li><b>Lớp 5 – Miroir Glaze Vert:</b> Lớp phủ bóng màu xanh lá ngọc.</li></ul>
HTML,
            'usage' => <<<'HTML'
<ul class="no-dot"><li>Bảo quản bánh trong hộp kín, giữ ở ngăn mát tủ lạnh (2–6°C).</li><li>Tránh để bánh tiếp xúc trực tiếp với ánh nắng.</li><li>Bánh ngon nhất khi dùng trong vòng 24 giờ.</li></ul>
HTML,
            'bonus' => <<<'HTML'
<ul class="no-dot"><li>Bộ dao, muỗng và dĩa gỗ thủ công.</li><li>Hộp nến nhỏ giúp trang trí tiệc.</li><li>Thiệp cảm ơn La Cuisine Ngọt.</li></ul>
HTML,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 3,
            'product_name' => 'Blanche Figues & Framboises',
            'category_id' => 1,
            'description' => <<<'HTML'
<p>Bản giao hưởng giữa vị chua thanh của mâm xôi, độ ngọt dịu của sung chín và sự béo mịn của sô cô la trắng.</p>
HTML,
            'price' => 650000,
            'original_price' => 750000,
            'quantity' => 10,
            'status' => 'available',
            'image_url' => 'assets/images/blanche-figues&framboises.jpg',
            'weight' => 550,
            'shelf_life' => 3,
            'is_featured' => true,
            'short_intro' => '<b>Sung – Mâm Xôi – Sô Cô La Trắng</b>',
            'short_paragraph' => 'Chiếc entremets mang vẻ tinh tế với lớp gương sô cô la trắng bóng mịn bao phủ.',
            'structure' => <<<'HTML'
<ul><li><b>Lớp 1 – Cốt bánh mâm xôi:</b> Bánh bông xốp mềm nhẹ.</li><li><b>Lớp 2 – Compoté sung – mâm xôi:</b> Hỗn hợp trái cây nấu chậm.</li><li><b>Lớp 3 – Mousse sô cô la trắng:</b> Mềm mượt, nhẹ bẫng như mây.</li><li><b>Lớp 4 – Gương sô cô la trắng:</b> Phủ bề mặt bằng glaçage mịn như lụa.</li></ul>
HTML,
            'usage' => <<<'HTML'
<ul class="no-dot"><li>Giữ lạnh 2–6°C.</li><li>Tránh ánh nắng trực tiếp.</li><li>Dùng trong vòng 24 giờ.</li></ul>
HTML,
            'bonus' => '<ul class="no-dot"><li>Bộ phụ kiện trang trí mini.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 4,
            'product_name' => 'Mousse Chanh Dây',
            'category_id' => 2,
            'description' => <<<'HTML'
<p>Bánh Mousse Chanh Dây là món tráng miệng tinh tế, mang đến cảm giác tươi mát và sảng khoái.</p>
HTML,
            'price' => 550000,
            'original_price' => 600000,
            'quantity' => 25,
            'status' => 'available',
            'image_url' => 'assets/images/mousse-chanh-day.jpg',
            'weight' => 450,
            'shelf_life' => 2,
            'is_featured' => true,
            'short_intro' => '<b>Chanh dây, whipping cream, phô mai mascarpone</b>',
            'short_paragraph' => 'Hòa quyện hoàn hảo vị chua thanh của chanh dây với lớp mousse whipping mềm mịn.',
            'structure' => <<<'HTML'
<ul><li><b>Lớp 1 – Đế bánh:</b> Giòn rụm, thơm bơ.</li><li><b>Lớp 2 – Kem chanh dây:</b> Mousse mềm mượt, béo nhẹ.</li><li><b>Lớp 3 – Gelée chanh dây:</b> Lớp gelée tươi mát.</li></ul>
HTML,
            'usage' => '<ul class="no-dot"><li>Giữ lạnh và dùng trong ngày.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Tặng nến sinh nhật mini.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 5,
            'product_name' => 'Mousse Dưa Lưới',
            'category_id' => 2,
            'description' => <<<'HTML'
<p>Chiếc bánh mang đến cảm giác mát lành với dưa lưới mật Fuji nấu chậm.</p>
HTML,
            'price' => 550000,
            'original_price' => 600000,
            'quantity' => 20,
            'status' => 'available',
            'image_url' => 'assets/images/mousse-dua-luoi.jpg',
            'weight' => 450,
            'shelf_life' => 2,
            'is_featured' => true,
            'short_intro' => '<b>Dưa lưới hữu cơ, kem sữa, phô mai Mascarpone</b>',
            'short_paragraph' => 'Vị thơm béo nhẹ nhàng từ phô mai kết hợp cùng dưa lưới mật.',
            'structure' => '<ul><li>Lớp bánh vanilla mềm.</li><li>Dưa lưới tươi hạt lựu.</li><li>Mousse dưa lưới mềm mượt.</li></ul>',
            'usage' => '<ul class="no-dot"><li>Ngon nhất trong 24 giờ.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Thiệp chúc mừng.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 6,
            'product_name' => 'Mousse Việt Quất',
            'category_id' => 2,
            'description' => <<<'HTML'
<p>Bánh Mousse Việt Quất là sự kết hợp hoàn hảo giữa vị chua nhẹ thanh mát của quả việt quất và vị béo ngậy của kem tươi.</p>
HTML,
            'price' => 550000,
            'original_price' => 600000,
            'quantity' => 18,
            'status' => 'available',
            'image_url' => 'assets/images/mousse-viet-quat.jpg',
            'weight' => 450,
            'shelf_life' => 2,
            'short_intro' => '<b>Việt quất, whipping cream</b>',
            'short_paragraph' => 'Mousse mềm mượt, hòa quyện vị chua nhẹ.',
            'structure' => '<ul><li>Đế bánh bơ giòn.</li><li>Mousse việt quất tím nhạt.</li><li>Phủ việt quất tươi.</li></ul>',
            'usage' => '<ul class="no-dot"><li>Ướp lạnh trước khi dùng.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Set phụ kiện mini.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 7,
            'product_name' => 'Orange Serenade',
            'category_id' => 3,
            'description' => <<<'HTML'
<p>Orange Serenade lấy cảm hứng từ tách trà Earl Grey ấm áp và lát cam tươi mát.</p>
HTML,
            'price' => 550000,
            'original_price' => 600000,
            'quantity' => 15,
            'status' => 'available',
            'image_url' => 'assets/images/orange-serenade.jpg',
            'weight' => 600,
            'shelf_life' => 3,
            'short_intro' => '<b>Cam tươi, Earl Grey, kem phô mai</b>',
            'short_paragraph' => 'Sự kết hợp thanh tao giữa hương trà và vị cam chua ngọt.',
            'structure' => '<ul><li>Gato trà bá tước.</li><li>Jelly cam.</li><li>Kem phô mai cam.</li><li>Kem Earl Grey.</li></ul>',
            'usage' => '<ul class="no-dot"><li>Giữ lạnh, tránh nhiệt cao.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Thiệp tặng kèm.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 8,
            'product_name' => 'Strawberry Cloud Cake',
            'category_id' => 3,
            'description' => <<<'HTML'
<p>Strawberry Cloud Cake mang phong vị tươi sáng của dâu mọng và việt quất ngọt thanh.</p>
HTML,
            'price' => 500000,
            'original_price' => 550000,
            'quantity' => 12,
            'status' => 'available',
            'image_url' => 'assets/images/strawberry-cloud-cake.jpg',
            'weight' => 650,
            'shelf_life' => 3,
            'short_intro' => '<b>Dâu tươi, việt quất, kem tươi</b>',
            'short_paragraph' => 'Từng lớp bánh hòa quyện vị béo nhẹ và trái cây tươi mát.',
            'structure' => '<ul><li>Cốt vanilla mềm ẩm.</li><li>Kem tươi whipping.</li><li>Mặt bánh phủ dâu & việt quất.</li></ul>',
            'usage' => '<ul class="no-dot"><li>Dùng lạnh.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Nến sinh nhật.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 9,
            'product_name' => 'Earl Grey Bloom',
            'category_id' => 3,
            'description' => <<<'HTML'
<p>Bản hòa ca của trà, trái cây và hương hoa dành cho những ai yêu nét đẹp thanh lịch.</p>
HTML,
            'price' => 500000,
            'original_price' => 550000,
            'quantity' => 10,
            'status' => 'available',
            'image_url' => 'assets/images/earl-grey-bloom.jpg',
            'weight' => 650,
            'shelf_life' => 3,
            'is_featured' => true,
            'short_intro' => '<b>Trà bá tước, xoài tươi, dâu tây</b>',
            'short_paragraph' => 'Lớp cốt trà thơm dịu kết hợp trái cây chua ngọt.',
            'structure' => '<ul><li>Cốt Earl Grey.</li><li>Nhân trái cây tươi.</li><li>Kem Earl Grey.</li></ul>',
            'usage' => '<ul class="no-dot"><li>Ướp lạnh trước khi dùng.</li></ul>',
            'bonus' => '<ul class="no-dot"><li>Set phụ kiện trang trí.</li></ul>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 10,
            'product_name' => 'Nón Sinh Nhật',
            'category_id' => 4,
            'description' => '<p>Nón sinh nhật xinh xắn</p>',
            'price' => 10000,
            'original_price' => 10000,
            'quantity' => 200,
            'status' => 'available',
            'image_url' => 'assets/images/non.jpg',
            'weight' => 20,
            'shelf_life' => 365,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 11,
            'product_name' => 'Pháo Hoa',
            'category_id' => 4,
            'description' => '<p>Pháo hoa trang trí bánh</p>',
            'price' => 55000,
            'original_price' => 55000,
            'quantity' => 150,
            'status' => 'available',
            'image_url' => 'assets/images/phaohoa.jpg',
            'weight' => 50,
            'shelf_life' => 365,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'product_id' => 12,
            'product_name' => 'Bóng Bay và Dây Trang Trí',
            'category_id' => 4,
            'description' => '<p>Set bóng bay và dây trang trí</p>',
            'price' => 40000,
            'original_price' => 40000,
            'quantity' => 100,
            'status' => 'available',
            'image_url' => 'assets/images/trang-tri.jpg',
            'weight' => 100,
            'shelf_life' => 365,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ],
    'images' => [
        ['image_id' => 1, 'product_id' => 1, 'image_url' => 'assets/images/entremets-rose.jpg', 'alt_text' => 'Entremets Rose - View 1', 'is_primary' => true, 'display_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['image_id' => 2, 'product_id' => 2, 'image_url' => 'assets/images/lime-and-basil-entremets.jpg', 'alt_text' => 'Lime and Basil - View 1', 'is_primary' => true, 'display_order' => 1, 'created_at' => now(), 'updated_at' => now()],
        ['image_id' => 3, 'product_id' => 3, 'image_url' => 'assets/images/blanche-figues&framboises.jpg', 'alt_text' => 'Blanche Figues - View 1', 'is_primary' => true, 'display_order' => 1, 'created_at' => now(), 'updated_at' => now()],
    ],
];

