<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class LegacySampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('promotion_usage')->truncate();
        DB::table('order_status_histories')->truncate();
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
        DB::table('complaint_responses')->truncate();
        DB::table('complaints')->truncate();
        DB::table('reviews')->truncate();
        DB::table('cart')->truncate();
        DB::table('wishlist')->truncate();
        DB::table('contacts')->truncate();
        DB::table('product_images')->truncate();
        DB::table('products')->truncate();
        DB::table('promotions')->truncate();
        DB::table('categories')->truncate();
        DB::table('users')->truncate();

        Schema::enableForeignKeyConstraints();

        $now = Carbon::now();

        $users = [
            ['user_id' => 1, 'username' => 'admin', 'email' => 'admin@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Quản trị viên', 'phone' => '0901234567', 'role' => 'admin', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 2, 'username' => 'staff01', 'email' => 'staff01@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Nhân viên 1', 'phone' => '0902345678', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 3, 'username' => 'customer01', 'email' => 'customer01@email.com', 'password_hash' => Hash::make('password'), 'full_name' => 'Nguyễn Văn A', 'phone' => '0903456789', 'role' => 'customer', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 4, 'username' => 'customer02', 'email' => 'customer02@email.com', 'password_hash' => Hash::make('password'), 'full_name' => 'Trần Thị B', 'phone' => '0904567890', 'role' => 'customer', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 5, 'username' => 'staff02', 'email' => 'cam.le@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Lê Thị Cẩm', 'phone' => '0902111222', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 6, 'username' => 'staff03', 'email' => 'dung.pham@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Phạm Văn Dũng', 'phone' => '0903222333', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 7, 'username' => 'staff04', 'email' => 'tuan.bui@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Bùi Minh Tuấn', 'phone' => '0904333444', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 8, 'username' => 'staff05', 'email' => 'oanh.vu@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Vũ Hoàng Oanh', 'phone' => '0905444555', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 9, 'username' => 'staff06', 'email' => 'han.dang@lacuisine.vn', 'password_hash' => Hash::make('password'), 'full_name' => 'Đặng Gia Hân', 'phone' => '0906555666', 'role' => 'staff', 'status' => 'active', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('users')->insert($users);

        $categories = [
            ['category_id' => 1, 'category_name' => 'Entremet', 'description' => 'Bánh entremet cao cấp với nhiều lớp hương vị tinh tế', 'slug' => 'entremet', 'display_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 2, 'category_name' => 'Mousse', 'description' => 'Bánh mousse mềm mịn, nhẹ nhàng', 'slug' => 'mousse', 'display_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 3, 'category_name' => 'Truyền thống', 'description' => 'Bánh truyền thống Việt Nam', 'slug' => 'truyen-thong', 'display_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['category_id' => 4, 'category_name' => 'Phụ kiện', 'description' => 'Các phụ kiện trang trí bánh', 'slug' => 'phu-kien', 'display_order' => 4, 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('categories')->insert($categories);

        $products = require database_path('seeders/data/products.php');

        $defaultProduct = [
            'unit' => 'cái',
            'ingredients' => null,
            'allergens' => null,
            'storage_conditions' => null,
            'usage' => null,
            'bonus' => null,
            'views' => 0,
            'sold_count' => 0,
            'is_new' => false,
            'is_active' => true,
            'weight' => null,
        ];

        $productRows = collect($products['products'])
            ->map(fn ($product) => array_merge($defaultProduct, $product))
            ->toArray();

        foreach ($productRows as $row) {
            DB::table('products')->insert($row);
        }
        DB::table('product_images')->insert($products['images']);

        DB::table('promotions')->insert([
            [
                'promotion_id' => 1,
                'promotion_code' => 'GIAM10TRON15',
                'promotion_name' => 'Giảm 10% cho đơn trên 1.500.000đ',
                'description' => 'Giảm 10% giá trị đơn hàng từ 1.500.000đ.',
                'promotion_type' => 'percent',
                'discount_value' => 10,
                'min_order_value' => 1500000,
                'quantity' => 200,
                'start_date' => '2025-11-01 00:00:00',
                'end_date' => '2028-12-31 23:59:59',
                'status' => 'active',
                'customer_type' => 'all',
                'created_by' => 1,
                'image_url' => 'assets/images/buy-1-get-1.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'promotion_id' => 2,
                'promotion_code' => 'FREESHIPLOYAL',
                'promotion_name' => 'Miễn phí giao hàng',
                'description' => 'Áp dụng cho khách hàng thân thiết.',
                'promotion_type' => 'free_shipping',
                'discount_value' => 0,
                'min_order_value' => 0,
                'quantity' => -1,
                'start_date' => '2025-01-01 00:00:00',
                'end_date' => '2025-12-31 23:59:59',
                'status' => 'active',
                'customer_type' => 'loyal',
                'created_by' => 1,
                'image_url' => 'assets/images/free-ship.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'promotion_id' => 3,
                'promotion_code' => 'FIRSTORDER10',
                'promotion_name' => 'Giảm 10% cho đơn hàng đầu tiên trong năm',
                'description' => 'Áp dụng giảm 10% cho đơn hàng đầu tiên của mỗi khách hàng trong năm.',
                'promotion_type' => 'percent',
                'discount_value' => 10,
                'min_order_value' => 0,
                'quantity' => -1,
                'start_date' => '2025-01-01 00:00:00',
                'end_date' => '2025-12-31 23:59:59',
                'status' => 'active',
                'customer_type' => 'all',
                'created_by' => 1,
                'image_url' => 'assets/images/gg.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $ordersData = require database_path('seeders/data/orders.php');

        $defaultOrder = [
            'note' => null,
            'delivery_date' => null,
            'delivery_time' => null,
            'promotion_code' => null,
            'confirmed_at' => null,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
            'staff_id' => null,
        ];

        foreach ($ordersData['orders'] as $order) {
            DB::table('orders')->insert(array_merge($defaultOrder, $order));
        }

        foreach ($ordersData['items'] as $item) {
            DB::table('order_items')->insert($item);
        }

        foreach ($ordersData['histories'] as $history) {
            DB::table('order_status_histories')->insert($history);
        }

        foreach ([
            ['review_id' => 1, 'product_id' => 1, 'user_id' => 3, 'order_id' => 1, 'rating' => 5, 'title' => 'Bánh rất ngon!', 'content' => 'Entremets Rose vị ngon, đẹp mắt, phục vụ tiệc sinh nhật rất ổn.', 'is_verified_purchase' => true, 'status' => 'approved', 'created_at' => $now->copy()->subDays(2), 'updated_at' => $now->copy()->subDays(2)],
            ['review_id' => 2, 'product_id' => 4, 'user_id' => 3, 'order_id' => 1, 'rating' => 4, 'title' => 'Mousse chanh dây tươi mát', 'content' => 'Vị chanh dây rất thơm, bánh mềm mịn.', 'is_verified_purchase' => true, 'status' => 'approved', 'created_at' => $now->copy()->subDays(2), 'updated_at' => $now->copy()->subDays(2)],
            ['review_id' => 3, 'product_id' => 2, 'user_id' => 4, 'order_id' => 2, 'rating' => 5, 'title' => 'Tuyệt vời!', 'content' => 'Kết hợp vị chanh và húng quế rất mới lạ.', 'is_verified_purchase' => true, 'status' => 'approved', 'created_at' => $now->copy()->subDay(), 'updated_at' => $now->copy()->subDay()],
            ['review_id' => 4, 'product_id' => 3, 'user_id' => 3, 'order_id' => 5, 'rating' => 5, 'title' => 'Chất lượng tuyệt hảo', 'content' => 'Sang trọng, ngon miệng.', 'is_verified_purchase' => true, 'status' => 'approved', 'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(20)],
            ['review_id' => 5, 'product_id' => 9, 'user_id' => 3, 'order_id' => 5, 'rating' => 4, 'title' => 'Bánh dâu ngon', 'content' => 'Strawberry Cloud Cake nhẹ nhàng, vị dâu tươi.', 'is_verified_purchase' => true, 'status' => 'pending', 'created_at' => $now->copy()->subDays(20), 'updated_at' => $now->copy()->subDays(20)],
        ] as $review) {
            DB::table('reviews')->insert($review);
        }

        foreach ([
            ['complaint_id' => 1, 'complaint_code' => 'CPL001', 'order_id' => 1, 'customer_id' => 3, 'complaint_type' => 'product_quality', 'title' => 'Bánh bị móp một góc', 'content' => 'Bánh Entremets Rose bị móp góc do vận chuyển.', 'status' => 'processing', 'priority' => 'high', 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(3)],
            ['complaint_id' => 2, 'complaint_code' => 'CPL002', 'order_id' => 5, 'customer_id' => 3, 'complaint_type' => 'delivery', 'title' => 'Giao hàng trễ 1 ngày', 'content' => 'Đơn hàng được hẹn giao vào ngày 20/12 nhưng đến ngày 21/12 mới nhận được.', 'status' => 'resolved', 'priority' => 'medium', 'resolution' => 'Hoàn 50,000đ phí ship và tặng voucher 100,000đ.', 'resolved_at' => $now->copy()->subDays(5), 'created_at' => $now->copy()->subDays(10), 'updated_at' => $now->copy()->subDays(5)],
            ['complaint_id' => 3, 'complaint_code' => 'CPL003', 'order_id' => 2, 'customer_id' => 4, 'complaint_type' => 'service', 'title' => 'Nhân viên tư vấn chưa nhiệt tình', 'content' => 'Nhân viên trả lời khá nhanh và không giải thích rõ ràng.', 'status' => 'pending', 'priority' => 'low', 'created_at' => $now->copy()->subDay(), 'updated_at' => $now->copy()->subDay()],
        ] as $complaint) {
            DB::table('complaints')->insert($complaint);
        }

        foreach ([
            ['response_id' => 1, 'complaint_id' => 1, 'user_id' => 1, 'user_type' => 'admin', 'content' => 'Chúng tôi xin lỗi về sự cố này. Shop sẽ giao sản phẩm mới trong ngày hôm nay.', 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(3)],
            ['response_id' => 2, 'complaint_id' => 2, 'user_id' => 3, 'user_type' => 'customer', 'content' => 'Cảm ơn shop đã xử lý nhanh chóng!', 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
            ['response_id' => 3, 'complaint_id' => 2, 'user_id' => 1, 'user_type' => 'admin', 'content' => 'Shop rất vui khi bạn hài lòng. Mong bạn tiếp tục ủng hộ!', 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(5)],
        ] as $response) {
            DB::table('complaint_responses')->insert($response);
        }

        foreach ([
            ['cart_id' => 1, 'user_id' => 3, 'product_id' => 7, 'quantity' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['cart_id' => 2, 'user_id' => 3, 'product_id' => 12, 'quantity' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['cart_id' => 3, 'user_id' => 4, 'product_id' => 1, 'quantity' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['cart_id' => 4, 'user_id' => 4, 'product_id' => 10, 'quantity' => 3, 'created_at' => $now, 'updated_at' => $now],
        ] as $cartRow) {
            DB::table('cart')->insert($cartRow);
        }

        foreach ([
            ['wishlist_id' => 1, 'user_id' => 3, 'product_id' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['wishlist_id' => 2, 'user_id' => 3, 'product_id' => 6, 'created_at' => $now, 'updated_at' => $now],
            ['wishlist_id' => 3, 'user_id' => 4, 'product_id' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['wishlist_id' => 4, 'user_id' => 4, 'product_id' => 8, 'created_at' => $now, 'updated_at' => $now],
        ] as $wish) {
            DB::table('wishlist')->insert($wish);
        }

        foreach ([
            ['contact_id' => 1, 'customer_id' => 3, 'subject' => 'Hỏi về bánh Entremet', 'message' => 'Cho mình hỏi bánh Entremets Rose còn hàng không?', 'status' => 'pending', 'created_at' => $now->copy()->subDays(2), 'updated_at' => $now->copy()->subDays(2)],
            ['contact_id' => 2, 'customer_id' => 4, 'subject' => 'Góp ý về giao hàng', 'message' => 'Shipper giao hàng hôm qua hơi chậm, mong shop cải thiện.', 'status' => 'pending', 'created_at' => $now->copy()->subDay(), 'updated_at' => $now->copy()->subDay()],
            ['contact_id' => 3, 'customer_id' => 3, 'subject' => 'Yêu cầu tư vấn bánh Mousse', 'message' => 'Mình muốn đặt bánh Mousse Chanh Dây cho tiệc sinh nhật 10 người, tư vấn giúp mình kích thước nhé.', 'status' => 'responded', 'responded_by' => 2, 'responded_at' => $now->copy()->subDays(4), 'created_at' => $now->copy()->subDays(5), 'updated_at' => $now->copy()->subDays(4)],
            ['contact_id' => 4, 'customer_id' => 4, 'subject' => 'Phản hồi về Strawberry Cloud Cake', 'message' => 'Bánh lần trước rất ngon, cảm ơn shop!', 'status' => 'responded', 'responded_by' => 2, 'responded_at' => $now->copy()->subDays(2), 'created_at' => $now->copy()->subDays(3), 'updated_at' => $now->copy()->subDays(2)],
        ] as $contact) {
            DB::table('contacts')->insert($contact);
        }
    }
}
