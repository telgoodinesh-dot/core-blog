<?php

class Blogs
{

    public function __construct()
    {

    }

    public function getBlogs(): array
    {
        return [
            [
                'title' => '5 Tips to Get the Most Out of Your Smartphone',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&q=80',
                'description' => 'Learn how to extend battery life, optimize performance, and make the most of your smartphone with these practical tips.',
                'created_at' => '2026-06-15',
            ],
            [
                'title' => 'How to Choose the Right Mobile Plan for Your Needs',
                'image' => 'https://images.unsplash.com/photo-1556656793-08538906a9f8?w=800&q=80',
                'description' => 'Not sure which mobile plan is right for you? Discover the key factors to consider before selecting a plan.',
                'created_at' => '2026-06-10',
            ],
            [
                'title' => 'Staying Safe Online: Essential Mobile Security Tips',
                'image' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=800&q=80',
                'description' => 'Protect your personal information and keep your device secure with these essential mobile security best practices.',
                'created_at' => '2026-06-05',
            ]
        ];
    }

    public function addBlog(): array
    {
        return [
            'status' => false,
            'message' => 'Adding blogs is not supported for static blog data.'
        ];
    }

    public function updateBlog(): array
    {
        return [
            'status' => false,
            'message' => 'Updating blogs is not supported for static blog data.'
        ];
    }

    public function deleteBlog(): array
    {
        return [
            'status' => false,
            'message' => 'Deleting blogs is not supported for static blog data.'
        ];
    }
}