    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 flex flex-col lg:flex-row gap-8">
        <!-- Recent Articles -->
        <div class="lg:w-2/3">
            @include('home.recent_articles')
        </div>
        
        <!-- Sidebar -->
        <aside class="lg:w-1/3 space-y-8">
            <!-- About Widget -->
            @include('home.about_blog')            
            <!-- Categories Widget -->
            @include('home.categories')
            <!-- newsletter -->
            @include('home.newsletter')
        </aside>
    </div>