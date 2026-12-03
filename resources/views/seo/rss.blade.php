<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $profile?->full_name ?? 'Hari Singh Thagunna' }} — Developer Blog</title>
        <link>{{ route('blog.index') }}</link>
        <description>{{ $profile?->meta_description ?? 'Technical articles on Laravel, PHP, MySQL, and full-stack web development.' }}</description>
        <language>en</language>
        <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml" />
        @foreach($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ route('blog.show', $post->slug) }}</link>
                <guid isPermaLink="true">{{ route('blog.show', $post->slug) }}</guid>
                <description><![CDATA[{{ $post->effective_meta_description }}]]></description>
                @if($post->published_at)
                    <pubDate>{{ $post->published_at->toRfc2822String() }}</pubDate>
                @endif
                @if($post->category)
                    <category>{{ $post->category }}</category>
                @endif
            </item>
        @endforeach
    </channel>
</rss>
