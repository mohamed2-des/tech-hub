<?php

return [


 

    'settings' => 'Settings',


    'admin' => [
        'singular' => 'Admin',
        'plural' => 'Admins',
        'navigation_group' => 'Admins',
        'name' => 'Name',
        'email' => 'Email',
        'password' => 'Password',
        'roles' => 'Roles',
        'is_active' => 'Active',
        'avatar' => 'Profile photo',
        'basic_info' => 'Admin details',
        'creation_info' => 'Account metadata',
        'created_at' => 'Created at',
        'email_verified_at' => 'Email verified at',
        'validation_invalid' => 'Please enter valid data',
    ],


  





    // Blog (web frontend)
    'articles' => [
        'navigation_group' => 'Blog',
        'singular' => 'Article',
        'plural' => 'Articles',
        'content' => 'Content',
        'title_ar' => 'Title (Arabic)',
        'title_en' => 'Title (English)',
        'title' => 'Title',
        'excerpt_ar' => 'Excerpt (Arabic)',
        'excerpt_en' => 'Excerpt (English)',
        'body_ar' => 'Body (Arabic)',
        'body_en' => 'Body (English)',
        'slug' => 'Slug',
        'slug_hint' => 'Lowercase letters, numbers and dashes, like my-first-article',
        'category' => 'Section',
        'cover' => 'Cover image',
        'reading_minutes' => 'Reading time (minutes)',
        'lang' => 'Article language',
        'source' => 'Source',
        'source_name' => 'Source name',
        'source_url' => 'Source URL',
        'is_featured' => 'Featured',
        'is_active' => 'Published',
        'published_at' => 'Published at',
        'settings' => 'Settings',
        'created_at' => 'Created at',
        'source_section' => 'Original source',
        'cover_rss_hint' => 'Optional: an uploaded cover replaces the image from the source.',
        'reading_minutes_hint' => 'Leave empty to calculate it from the article body.',
        'bulk_show' => 'Publish',
        'bulk_hide' => 'Hide',
    ],
    'article_categories' => [
        'singular' => 'Section',
        'plural' => 'Sections',
        'name_ar' => 'Name (Arabic)',
        'name_en' => 'Name (English)',
        'name' => 'Name',
        'slug' => 'Slug',
        'order' => 'Order',
        'is_active' => 'Active',
        'articles_count' => 'Articles',
        'feeds_count' => 'Feeds',
        'delete_blocked' => 'This section still has articles or feeds. Move them first.',
        'delete_blocked_some' => ':count section(s) were not deleted because they still have articles or feeds.',
    ],
    'rss_feeds' => [
        'singular' => 'RSS feed',
        'plural' => 'RSS feeds',
        'name' => 'Source name',
        'url' => 'Feed URL',
        'category' => 'Default section',
        'lang' => 'Feed language',
        'is_active' => 'Active',
        'last_fetched_at' => 'Last import',
        'import_now' => 'Import now',
        'import_failed' => 'Import failed',
        'last_sync_status' => 'Sync status',
        'last_imported_count' => 'New in last sync',
        'articles_count' => 'Articles',
        'never_synced' => 'Not synced yet',
    ],
    'newsletter_subscribers' => [
        'singular' => 'Subscriber',
        'plural' => 'Newsletter subscribers',
        'email' => 'Email',
        'lang' => 'Language',
        'is_active' => 'Active',
        'created_at' => 'Subscribed at',
    ],
    'lang_options' => [
        'ar' => 'Arabic',
        'en' => 'English',
    ],
    // Website readers
    'reader' => [
        'navigation_group' => 'Readers',
        'singular' => 'Reader',
        'plural' => 'Readers',
        'avatar' => 'Avatar',
        'name' => 'Name',
        'email' => 'Email',
        'verified' => 'Email confirmed',
        'verified_at' => 'Email confirmed at',
        'not_verified' => 'Not confirmed',
        'google' => 'Google account',
        'interests' => 'Interests',
        'lang' => 'Language',
        'is_active' => 'Active',
        'joined_at' => 'Joined',
        'deleted' => 'Deleted reader',
        'basic_info' => 'Reader details',
        'stats_total' => 'Total readers',
        'stats_new_this_month' => 'New readers this month',
        'stats_last_month' => 'Last month: :count',
        'stats_verified' => 'Email confirmed',
    ],
];
