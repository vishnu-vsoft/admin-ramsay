<?php

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('categories')->delete();
        
        \DB::table('categories')->insert(array (
            0 => 
            array (
                'id' => 9,
                'name' => 'Condo/Townhouse',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => '2020-09-22 18:55:23',
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'id' => 10,
                'name' => 'Foreclosures',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'id' => 11,
                'name' => 'Lots/Land',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 => 
            array (
                'id' => 13,
                'name' => 'Multi family dwelling',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 => 
            array (
                'id' => 14,
                'name' => 'Single Family House',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 => 
            array (
                'id' => 15,
                'name' => 'Fractional',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 => 
            array (
                'id' => 16,
                'name' => 'Commercial',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 => 
            array (
                'id' => 17,
                'name' => 'Others',
                'parent_id' => 0,
                'description' => NULL,
                'status' => 'published',
                'author_id' => NULL,
                'author_type' => 'Botble\\ACL\\Models\\User',
                'icon' => NULL,
                'order' => 0,
                'is_featured' => 0,
                'is_default' => 0,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}