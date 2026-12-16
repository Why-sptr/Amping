<aside class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <div>
      <img src="{{ asset('assets-admin/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
    </div>
    <div>
      <h4 class="logo-text">Snacked</h4>
    </div>
    <div class="toggle-icon ms-auto"><i class="bi bi-list"></i></div>
  </div>

  <ul class="metismenu" id="menu">
    <li>
      <a href="{{ route('admins.index') }}">
        <div class="parent-icon"><i class="bi bi-speedometer2"></i></div>
        <div class="menu-title">Dashboard</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.activities.index') }}">
        <div class="parent-icon"><i class="bi bi-bicycle"></i></div>
        <div class="menu-title">Activity</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.blogs.index') }}">
        <div class="parent-icon"><i class="bi bi-journal-text"></i></div>
        <div class="menu-title">Blog</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.blog-categories.index') }}">
        <div class="parent-icon"><i class="bi bi-folder2-open"></i></div>
        <div class="menu-title">Blog Category</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.blog-tags.index') }}">
        <div class="parent-icon"><i class="bi bi-tags"></i></div>
        <div class="menu-title">Blog Tag</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.galleries.index') }}">
        <div class="parent-icon"><i class="bi bi-images"></i></div>
        <div class="menu-title">Gallery</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.media.index') }}">
        <div class="parent-icon"><i class="bi bi-collection-play"></i></div>
        <div class="menu-title">Media</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.qnas.index') }}">
        <div class="parent-icon"><i class="bi bi-question-circle"></i></div>
        <div class="menu-title">Qna</div>
      </a>
    </li>
    <li>
      <a href="{{ route('admin.testimonis.index') }}">
        <div class="parent-icon"><i class="bi bi-chat-quote"></i></div>
        <div class="menu-title">Testimoni</div>
      </a>
    </li>
  </ul>
</aside>
