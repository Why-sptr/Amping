<!-- Bootstrap bundle JS -->
<script src="{{ asset('assets-admin/js/bootstrap.bundle.min.js') }}"></script>
<!--plugins-->
<script src="{{ asset('assets-admin/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/form-select2.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/simplebar/js/simplebar.min.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/metismenu/js/metisMenu.min.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets-admin/js/pace.min.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/chartjs/js/Chart.min.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/chartjs/js/Chart.extension.js') }}"></script>
<script src="{{ asset('assets-admin/plugins/apexcharts-bundle/js/apexcharts.min.js') }}"></script>
<!--app-->
<script src="{{ asset('assets-admin/js/app.js') }}"></script>
<script src="{{ asset('assets-admin/js/index.js') }}"></script>
<script>
  new PerfectScrollbar(".best-product")
</script>
@if (request()->routeIs('admin.blogs.create', 'admin.blogs.edit'))
  <script src="{{ asset('assets-admin/js/blog-rich-text.js') }}"></script>
@endif