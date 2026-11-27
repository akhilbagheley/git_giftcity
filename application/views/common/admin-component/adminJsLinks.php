 <!-- Back to Top -->
 <a href="javascript:void(0);" class="back-to-top">
     <i class="bi bi-arrow-up"></i>
 </a>
 <!-- Vendor JS Files -->
 <script src="<?= base_url('admin_assets/js/bootstrap.bundle.min.js'); ?>"></script>
 <script src="<?= base_url('assets/public/js/jquery.min.js'); ?>"></script>
 <script src="<?= base_url('admin_assets/js/main.js'); ?>"></script>
 <script>
  $(function () {  
    const fixDT = () => {
        $('.dataTable').each(function () {
            if ($.fn.DataTable.isDataTable(this)) {
                const t = $(this).DataTable();
                t.columns.adjust().draw(false);
                t.fixedColumns && t.fixedColumns().relayout();
            }
        });
    };
 
    let timer;
    const run = (delay = 150) => {
        clearTimeout(timer);
        timer = setTimeout(fixDT, delay);
    };
 
    $(window).off('resize.dtFix').on('resize.dtFix', () => run()); 
    let prev = $('body').hasClass('sidebar-collapse'); 
    new MutationObserver(() => {
        const curr = $('body').hasClass('sidebar-collapse');
        if (curr !== prev) {
            prev = curr;
            run(300);  
        }
    }).observe(document.body, {
        attributes: true,
        attributeFilter: ['class']
    }); 
    $(document).on('click.dtFix', '.header-left .sidebar-toggle, [data-widget="pushmenu"]', () => {
        run(300);
    }); 
    $(document).on('shown.bs.tab shown.bs.modal', () => run(200));

});
 </script>