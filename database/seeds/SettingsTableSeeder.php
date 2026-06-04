<?php

use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('settings')->delete();

        \DB::table('settings')->insert(array (
            0 =>
            array (
                'id' => 5,
                'key' => 'theme',
                'value' => 'flex-home',
                'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 =>
            array (
                'id' => 10,
                'key' => 'activated_plugins',
                'value' => '["real-estate","audit-log","blog","language","newsletter","contact","captcha","note","backup","analytics","location","career","social-login","vendor","payment","translation","cookie-consent","razorpay","paystack"]',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 =>
            array (
                'id' => 11,
                'key' => 'admin_email',
                'value' => 'admin@botble.com',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 =>
            array (
                'id' => 12,
                'key' => 'time_zone',
                'value' => 'UTC',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 =>
            array (
                'id' => 13,
                'key' => 'enable_send_error_reporting_via_email',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 =>
            array (
                'id' => 16,
                'key' => 'admin_title',
                'value' => 'Ramsay Real Estate',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 =>
            array (
                'id' => 17,
                'key' => 'rich_editor',
                'value' => 'ckeditor',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 =>
            array (
                'id' => 18,
                'key' => 'default_admin_theme',
                'value' => 'default',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            8 =>
            array (
                'id' => 19,
                'key' => 'enable_change_admin_theme',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            9 =>
            array (
                'id' => 20,
                'key' => 'enable_multi_language_in_admin',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            10 =>
            array (
                'id' => 21,
                'key' => 'enable_cache',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            11 =>
            array (
                'id' => 22,
                'key' => 'cache_time',
                'value' => '10',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            12 =>
            array (
                'id' => 23,
                'key' => 'cache_admin_menu_enable',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            13 =>
            array (
                'id' => 24,
                'key' => 'optimize_page_speed_enable',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            14 =>
            array (
                'id' => 27,
                'key' => 'cache_time_site_map',
                'value' => '3600',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            15 =>
            array (
                'id' => 28,
                'key' => 'show_admin_bar',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            16 =>
            array (
                'id' => 29,
                'key' => 'theme-flex-home-site_title',
                'value' => 'Ramsay Real Estate',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            17 =>
            array (
                'id' => 30,
                'key' => 'theme-flex-home-show_site_name',
                'value' => '0',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            18 =>
            array (
                'id' => 33,
                'key' => 'theme-flex-home-copyright',
                'value' => '© 2020 Ramsay Real Estate',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            19 =>
            array (
                'id' => 36,
                'key' => 'theme-flex-home-home_banner',
                'value' => 'banner/banner.jpg',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            20 =>
            array (
                'id' => 37,
                'key' => 'theme-flex-home-logo',
                'value' => '43ac79a6432a2775eec3b12829e78073.png',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            21 =>
            array (
                'id' => 40,
                'key' => 'theme-flex-home-facebook',
                'value' => 'https://www.facebook.com',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            22 =>
            array (
                'id' => 41,
                'key' => 'theme-flex-home-youtube',
                'value' => 'https://youtube.com',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            23 =>
            array (
                'id' => 44,
                'key' => 'theme-flex-home-hotline',
                'value' => '18006268',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            24 =>
            array (
                'id' => 45,
                'key' => 'theme-flex-home-address',
                'value' => 'North Link Building, 10 Admiralty Street, 757695 Singapore',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            25 =>
            array (
                'id' => 46,
                'key' => 'theme-flex-home-email',
                'value' => 'contact@flex-home.com',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            26 =>
            array (
                'id' => 49,
                'key' => 'theme-flex-home-logo_white',
                'value' => 'logo/logo-white.png',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            27 =>
            array (
                'id' => 50,
                'key' => 'membership_authorization_at',
                'value' => '2020-08-16 13:09:41',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            28 =>
            array (
                'id' => 56,
                'key' => 'enable_captcha',
                'value' => '0',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            29 =>
            array (
                'id' => 57,
                'key' => 'captcha_site_key',
                'value' => 'no-captcha-site-key',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            30 =>
            array (
                'id' => 58,
                'key' => 'captcha_secret',
                'value' => 'no-captcha-secret',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            31 =>
            array (
                'id' => 65,
                'key' => 'store_weight_unit',
                'value' => 'g',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            32 =>
            array (
                'id' => 66,
                'key' => 'store_width_height_unit',
                'value' => 'cm',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            33 =>
            array (
                'id' => 67,
                'key' => 'currencies_is_default',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            34 =>
            array (
                'id' => 68,
                'key' => 'language_hide_default',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            35 =>
            array (
                'id' => 69,
                'key' => 'language_display',
                'value' => 'all',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            36 =>
            array (
                'id' => 70,
                'key' => 'language_switcher_display',
                'value' => 'list',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            37 =>
            array (
                'id' => 71,
                'key' => 'language_hide_languages',
                'value' => '[]',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            38 =>
            array (
                'id' => 72,
                'key' => 'language_show_default_item_if_current_version_not_existed',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            39 =>
            array (
                'id' => 73,
                'key' => 'theme-flex-home-seo_title',
                'value' => 'Ramsay Real Estate',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            40 =>
            array (
                'id' => 80,
                'key' => 'blog_page_id',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            41 =>
            array (
                'id' => 85,
                'key' => 'theme-flex-home-vi-site_title',
                'value' => 'Flex Home - Trang thông tin mua bán Bất Động Sản',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            42 =>
            array (
                'id' => 86,
                'key' => 'theme-flex-home-vi-show_site_name',
                'value' => '0',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            43 =>
            array (
                'id' => 87,
                'key' => 'theme-flex-home-vi-seo_title',
                'value' => 'Flex Home - Trang thông tin mua bán Bất Động Sản',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            44 =>
            array (
                'id' => 89,
                'key' => 'theme-flex-home-vi-home_banner',
                'value' => 'banner/banner.jpg',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            45 =>
            array (
                'id' => 90,
                'key' => 'theme-flex-home-vi-copyright',
                'value' => '© 2020 Flex Home là một sản phẩm về lĩnh vực bất động sản của Botble Team',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            46 =>
            array (
                'id' => 91,
                'key' => 'theme-flex-home-vi-hotline',
                'value' => '18006268',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            47 =>
            array (
                'id' => 92,
                'key' => 'theme-flex-home-vi-address',
                'value' => 'Tòa nhà North Link, Đường 10 Admiralty, 757695 Singapore',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            48 =>
            array (
                'id' => 93,
                'key' => 'theme-flex-home-vi-email',
                'value' => 'contact@flex-home.com',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            49 =>
            array (
                'id' => 95,
                'key' => 'theme-flex-home-vi-logo',
                'value' => 'logo/logo.png',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            50 =>
            array (
                'id' => 96,
                'key' => 'theme-flex-home-vi-logo_white',
                'value' => 'logo/logo-white.png',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            51 =>
            array (
                'id' => 104,
                'key' => 'theme-flex-home-vi-facebook',
                'value' => 'https://www.facebook.com',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            52 =>
            array (
                'id' => 105,
                'key' => 'theme-flex-home-vi-youtube',
                'value' => 'https://youtube.com',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            53 =>
            array (
                'id' => 133,
                'key' => 'theme-flex-home-favicon',
                'value' => '43ac79a6432a2775eec3b12829e78073.png',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            54 =>
            array (
                'id' => 143,
                'key' => 'theme-flex-home-vi-favicon',
                'value' => 'logo/favicon.png',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            55 =>
            array (
                'id' => 148,
                'key' => 'theme-flex-home-seo_description',
                'value' => 'Find your favorite homes at Ramsay Real Estate',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            56 =>
            array (
                'id' => 149,
                'key' => 'theme-flex-home-about-us',
            'value' => 'Founded on August 28, 1993 (formerly known as Truong Thinh Phat Construction Co., Ltd.), Flex Home operates in the field of real estate business, building villas for rent.

Slogan "Breaking time, through space".',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            57 =>
            array (
                'id' => 150,
                'key' => 'theme-flex-home-home_project_description',
                'value' => 'We make the best choices with the hottest and most prestigious projects, please visit the details below to find out more',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            58 =>
            array (
                'id' => 151,
                'key' => 'theme-flex-home-home_description_for_properties_by_locations',
                'value' => 'Each place is a good choice, it will help you make the right decision, do not miss the opportunity to discover our wonderful properties.',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            59 =>
            array (
                'id' => 152,
                'key' => 'theme-flex-home-home_description_for_news',
                'value' => 'Below is the latest real estate news we get regularly updated from reliable sources.',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            60 =>
            array (
                'id' => 153,
                'key' => 'theme-flex-home-vi-seo_description',
                'value' => 'Tìm ngôi nhà yêu thích tại FlexHome',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            61 =>
            array (
                'id' => 154,
                'key' => 'theme-flex-home-vi-about-us',
            'value' => 'Được thành lập ngày 28 - 08 -1993 (tiền thân là công ty TNHH Xây Dựng Trường Thịnh Phát), Flex Home hoạt động trong lĩnh vực kinh doanh bất động sản, xây biệt thự cho thuê.
Phương châm  “Đánh bật thời gian, xuyên qua không gian"',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            62 =>
            array (
                'id' => 155,
                'key' => 'theme-flex-home-vi-home_project_description',
                'value' => 'Chúng tôi đưa ra những lựa chọn tốt nhất với những dự án hot và uy tín bậc nhất hiện nay, hãy truy cập vào thông tin chi tiết bên dưới để tìm hiểu thêm nhé.',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            63 =>
            array (
                'id' => 156,
                'key' => 'theme-flex-home-vi-home_description_for_properties_by_locations',
                'value' => 'Mỗi căn hộ là một lựa chọn tốt, nó sẽ giúp bạn đưa ra quyết định đúng đắn, đừng bỏ lỡ cơ hội khám phá những căn hộ tuyệt vời của chúng tôi.',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            64 =>
            array (
                'id' => 157,
                'key' => 'theme-flex-home-vi-home_description_for_news',
                'value' => 'Bên dưới đây là những tin tức mới nhất về lĩnh vực bất động sản được chúng tôi cập nhật thường xuyên từ những nguồn tin đáng tin cậy.',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            65 =>
            array (
                'id' => 167,
                'key' => 'theme-flex-home-primary_font',
                'value' => 'Roboto',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            66 =>
            array (
                'id' => 168,
                'key' => 'theme-flex-home-twitter',
                'value' => NULL,
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            67 =>
            array (
                'id' => 169,
                'key' => 'theme-flex-home-number_of_featured_projects',
                'value' => '4',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            68 =>
            array (
                'id' => 170,
                'key' => 'theme-flex-home-number_of_featured_cities',
                'value' => '8',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            69 =>
            array (
                'id' => 171,
                'key' => 'theme-flex-home-number_of_properties_for_sell',
                'value' => '8',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            70 =>
            array (
                'id' => 172,
                'key' => 'theme-flex-home-number_of_properties_for_rent',
                'value' => '4',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            71 =>
            array (
                'id' => 173,
                'key' => 'theme-flex-home-number_of_projects_per_page',
                'value' => '12',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            72 =>
            array (
                'id' => 174,
                'key' => 'theme-flex-home-number_of_properties_per_page',
                'value' => '12',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            73 =>
            array (
                'id' => 175,
                'key' => 'theme-flex-home-number_of_related_projects',
                'value' => '8',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            74 =>
            array (
                'id' => 176,
                'key' => 'theme-flex-home-number_of_related_properties',
                'value' => '8',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            75 =>
            array (
                'id' => 177,
                'key' => 'theme-flex-home-properties_description',
                'value' => 'Each place is a good choice, it will help you make the right decision, do not miss the opportunity to discover our wonderful properties.',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            76 =>
            array (
                'id' => 178,
                'key' => 'theme-flex-home-home_description_for_properties_for_sale',
                'value' => 'Below is a list of properties that are currently up for sale',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            77 =>
            array (
                'id' => 179,
                'key' => 'theme-flex-home-home_description_for_properties_for_rent',
                'value' => 'Below is a detailed price list of each property for rent',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            78 =>
            array (
                'id' => 182,
                'key' => 'show_on_front',
                'value' => '7',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            79 =>
            array (
                'id' => 196,
                'key' => 'theme-flex-home-number_of_properties_for_sale',
                'value' => '4',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            80 =>
            array (
                'id' => 197,
                'key' => 'theme-flex-home-home_banner_description',
                'value' => 'Find your favorite homes at Flex Home',
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            81 =>
            array (
                'id' => 198,
                'key' => 'theme-flex-home-home_description_for_projects_by_locations',
                'value' => NULL,
                'type' => 'WEBSITE',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            82 =>
            array (
                'id' => 199,
                'key' => 'theme-flex-home-vi-primary_font',
                'value' => 'Nunito Sans',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            83 =>
            array (
                'id' => 200,
                'key' => 'theme-flex-home-vi-twitter',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            84 =>
            array (
                'id' => 201,
                'key' => 'theme-flex-home-vi-number_of_featured_projects',
                'value' => '4',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            85 =>
            array (
                'id' => 202,
                'key' => 'theme-flex-home-vi-number_of_featured_cities',
                'value' => '10',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            86 =>
            array (
                'id' => 203,
                'key' => 'theme-flex-home-vi-number_of_properties_for_sale',
                'value' => '8',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            87 =>
            array (
                'id' => 204,
                'key' => 'theme-flex-home-vi-number_of_properties_for_rent',
                'value' => '8',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            88 =>
            array (
                'id' => 205,
                'key' => 'theme-flex-home-vi-number_of_projects_per_page',
                'value' => '12',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            89 =>
            array (
                'id' => 206,
                'key' => 'theme-flex-home-vi-number_of_properties_per_page',
                'value' => '12',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            90 =>
            array (
                'id' => 207,
                'key' => 'theme-flex-home-vi-number_of_related_projects',
                'value' => '8',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            91 =>
            array (
                'id' => 208,
                'key' => 'theme-flex-home-vi-number_of_related_properties',
                'value' => '8',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            92 =>
            array (
                'id' => 209,
                'key' => 'theme-flex-home-vi-home_banner_description',
                'value' => 'Tìm ngôi nhà yêu thích tại FlexHome',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            93 =>
            array (
                'id' => 210,
                'key' => 'theme-flex-home-vi-properties_description',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            94 =>
            array (
                'id' => 211,
                'key' => 'theme-flex-home-vi-home_description_for_projects_by_locations',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            95 =>
            array (
                'id' => 212,
                'key' => 'theme-flex-home-vi-home_description_for_properties_for_sale',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            96 =>
            array (
                'id' => 213,
                'key' => 'theme-flex-home-vi-home_description_for_properties_for_rent',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            97 =>
            array (
                'id' => 214,
                'key' => 'payment_cod_name',
            'value' => 'Cash on delivery (COD)',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            98 =>
            array (
                'id' => 216,
                'key' => 'payment_cod_status',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            99 =>
            array (
                'id' => 217,
                'key' => 'payment_bank_transfer_name',
                'value' => 'Bank transfer',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            100 =>
            array (
                'id' => 219,
                'key' => 'payment_bank_transfer_status',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            101 =>
            array (
                'id' => 220,
                'key' => 'theme-flex-home-seo_og_image',
                'value' => NULL,
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            102 =>
            array (
                'id' => 221,
                'key' => 'theme-flex-home-primary_color',
                'value' => '#1D4182',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            103 =>
            array (
                'id' => 222,
                'key' => 'theme-flex-home-primary_color_hover',
                'value' => '#063A5D',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            104 =>
            array (
                'id' => 223,
                'key' => 'theme-flex-home-number_of_posts_in_a_category',
                'value' => '12',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            105 =>
            array (
                'id' => 224,
                'key' => 'theme-flex-home-number_of_posts_in_a_tag',
                'value' => '12',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            106 =>
            array (
                'id' => 225,
                'key' => 'theme-flex-home-cookie_consent_message',
                'value' => 'Your experience on this site will be improved by allowing cookies.',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            107 =>
            array (
                'id' => 226,
                'key' => 'theme-flex-home-cookie_consent_button_text',
                'value' => 'Allow cookies',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            108 =>
            array (
                'id' => 229,
                'key' => 'cookie_consent_enable',
                'value' => '1',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            109 =>
            array (
                'id' => 231,
                'key' => 'verify_account_email',
                'value' => '1',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            110 =>
            array (
                'id' => 236,
                'key' => 'captcha_type',
                'value' => 'v2',
               'type' => 'MISC',
                'required' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            111 =>
            array (
                'id' => 239,
                'key' => 'google_site_verification',
                'value' => 'AAFG',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            112 =>
            array (
                'id' => 240,
                'key' => 'google_analytics',
                'value' => 'aW',
                'type' => 'GENERAL',
                'required' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));


    }
}
