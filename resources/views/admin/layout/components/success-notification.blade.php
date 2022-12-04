@if (session('success'))
    <!-- BEGIN: Notification Content -->
    <div id="success-notification-content" class="toastify-content hidden flex"> <i class="text-success"
            data-feather="check-circle"></i>
        <div class="ml-4 mr-4">
            <div class="font-medium">Success!</div>
            <div class="text-slate-500 mt-1">{{ session('success') }}</div>
        </div>
    </div> <!-- END: Notification Content -->
    <button id="success-notification-toggle" style="visibility: hidden;" class="btn btn-primary">Show Notification</button>
@endif


@pushIf(session('success'), 'scriptsStack')
<script>
    document.getElementById("success-notification-toggle").click();
</script>
@endPushIf
