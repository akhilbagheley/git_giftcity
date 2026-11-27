<link href="<?= base_url('new_assets/css/fixedColumns.dataTables.min.css'); ?>" rel="stylesheet" />
<script src="<?= base_url('new_assets/js/dataTables.fixedColumns.min.js'); ?>"></script>
<script>
$(function () {
  // const table = $('#summaryTableView, #csCommitteePendingList').DataTable({
  //   paging: true,
  //   autoWidth: false,
  //   dom: '<"d-flex justify-content-between align-items-center mb-2"<l><"d-flex align-items-center"fB>>rtip',
  //   buttons: [
  //     {
  //       extend: 'excelHtml5',
  //       text: '<i class="fas fa-file-excel"></i> Export to Excel',
  //       className: 'btn btn-success btn-sm export-btn',
  //       title: 'Delay_Monitoring_Export'
  //     }
  //   ],
  //   // columns: [
  //   //   { width: '60px' },
  //   //   { width: '60px' },   // Sr. No.
  //   //   { width: '260px' },  // Agency Name
  //   //   null,                // Remaining auto
  //   //   null,
  //   //   null,
  //   //   null, 
  //   //   null
  //   // ],
  //   columnDefs: [
  //     {
  //       targets: 0, // numbering column
  //       orderable: false,
  //       searchable: false,
  //       render: function (data, type, row, meta) {
  //         return meta.row + meta.settings._iDisplayStart + 1;
  //       }
  //     }
  //   ],
  //   initComplete: function () {
  //     $('#summaryTableView, #csCommitteePendingList').css('table-layout', 'fixed');
  //   }
  // });

  // Sidebar auto-scroll on tab change
  $('#sideMenuTabBarView .nav-link').on('shown.bs.tab', function (e) {
    let $activeItem = $(e.target); // the clicked tab
    let $menu = $('#sideMenu');    // the sidebar container

    $menu.animate({
      scrollTop: $menu.scrollTop() + $activeItem.position().top
    }, 300);
  });
});

</script>