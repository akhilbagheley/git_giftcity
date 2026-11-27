<!DOCTYPE html>
<html lang="en">

<head>
  <title>Simhasth Dashboard</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="<?= base_url('new_assets/css/bootstrap-multiselect.css'); ?>" rel="stylesheet" />
  <?php $this->load->view('common/dashhead'); ?>

  <style>
    #cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr); 
      gap: 20px; 
    } 
    .card {
      border: 1px solid #ddd;
      border-radius: 8px;
      background: #fff;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    } 
    .card-media {
      display: block;
      border: none;
    } 
    .card-body {
      padding: 12px;
    } 
    .card-footer {
      padding: 12px;
      display: flex;
      justify-content: space-between;
    } 
    #cards {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
    }

    @media (max-width: 992px) {
      #cards {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      #cards {
        grid-template-columns: 1fr;
      }
    }
  </style>

</head>
<!--  -->

<body>
  <?php $this->load->view('common/dashheader'); ?>
  <main>
    <div class="page-header-view py-2 mb-3">
      <div class="container-fluid">
        <div class="page-top-title page-header m-0">
          <h2>Manuals</h2>
        </div>
      </div>
    </div>
    <div class="container-fluid">
      <div class="user__manual__filter form-layout form-group-label">
        <div class="row">
          <div class="col-lg-4 col-md-6 col-12">
            <div class="form-group">
              <label for="userManualCategory" class="form-label">Manual Category</label>
              <select name="userManualCategory[]" id="userManualCategory" class="form-control" multiple="multiple"></select>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 col-12">
            <div class="btn-toolbar mt-md-4 pt-md-1 mt-0 mb-2 pt-0" role="toolbar" aria-label="Toolbar with button groups">
              <button type="button" class="btn btn-primary">Search</button>
            </div>
          </div>
        </div>
      </div>
      <div class="card-grid" id="cards"></div>
    </div>
  </main>


  <?php $this->load->view('common/dashfooter'); ?>
  <?php $this->load->view('common/dashfoot'); ?>

  <script src="<?= base_url('new_assets/js/custom-theme.js'); ?>"></script>
  <script src="<?= base_url('new_assets/js/bootstrap-multiselect.js'); ?>"></script>




  <script>
    $(document).ready(function() {
      // Initialize multiselect
      $('#userManualCategory').multiselect({
        includeSelectAllOption: true,
        enableFiltering: true,
        buttonWidth: "100%",
        nonSelectedText: 'Select Manual Category',
        onChange: function() {
          // loadAjaxData(); // optional
        },
        onSelectAll: function() {
          // loadAjaxData();
        },
        onDeselectAll: function() {
          // loadAjaxData();
        }
      });

      // Fetch categories via AJAX
      $.ajax({
        url: "<?= base_url('Training/getCategories'); ?>",
        type: "GET",
        dataType: "json",
        success: function(data) {
          let categorySelect = $("#userManualCategory");
          categorySelect.empty(); // clear old options

          $.each(data, function(index, row) {
            categorySelect.append(`<option value="${row.id}">${row.category_name}</option>`);
          });

          // VERY IMPORTANT: refresh/rebuild the multiselect after adding options
          $('#userManualCategory').multiselect('rebuild');
        },
        error: function(xhr, status, error) {
          console.error("Error fetching categories:", error);
        }
      });
    });
  </script>



  <!-- <script>
    $(document).ready(function() {
      function loadManuals() {
        $.ajax({
          url: "<?= base_url('Training/getManuals'); ?>",
          type: "GET",
          dataType: "json",
          success: function(data) {
            let cardsContainer = $("#cards");
            cardsContainer.empty();

            if (data.length === 0) {
              cardsContainer.append("<p>No manuals available</p>");
              return;
            }

            data.forEach(function(row) {
              // If you want a PDF preview image, you can use Google Docs Viewer thumbnail
              let pdfThumb = `https://drive.google.com/viewerng/viewer?embedded=true&url=<?= base_url() ?>${row.file_path}`;
              // Generate card
              let card = `
                <article class="card" data-categories="${row.category_name}">
                  
                  <iframe class="card-media" src="https://drive.google.com/viewerng/viewer?embedded=true&url=<?= base_url() ?>${row.file_path}" width="100%" height="200"></iframe>

                  <div class="card-body">
                    <div class="title-row">
                      <h3 class="card-title">${row.manual_name_english}</h3>
                      <div class="meta"></div>
                    </div>
                    <p class="meta">${row.manual_name_hindi}</p>
                    <div class="badges" aria-hidden="true">
                      <span class="badge">${row.category_name}</span>
                    </div>
                  </div>
                  <div class="card-footer">
                    <a href="<?= base_url() ?>${row.file_path}" target="_blank" class="btn">View</a>
                    <a href="<?= base_url() ?>${row.file_path}" download class="btn secondary">Download</a>
                  </div>
                </article>`;

              cardsContainer.append(card);
            });
          },
          error: function(xhr, status, error) {
            console.error("Error fetching manuals:", error);
          }
        });
      }

      // Load manuals on page load
      loadManuals();
    });
  </script> -->



  <script>
    $(document).ready(function() {

      function loadManuals(categoryIds = []) {
        $.ajax({
          url: "<?= base_url('Training/getManuals'); ?>",
          type: "GET",
          data: {
            category_ids: categoryIds
          }, // pass selected categories
          dataType: "json",
          success: function(data) {
            let cardsContainer = $("#cards");
            cardsContainer.empty();

            if (data.length === 0) {
              cardsContainer.append("<p>No manuals available</p>");
              return;
            }

            data.forEach(function(row) {
              let card = `
              <article class="card" data-categories="${row.category_name}">
                <img src="<?= base_url() ?>${row.thumbnail_path}" alt="${row.manual_name_english}" class="img-thumbnail card-media" width="100%" height="200">

                <div class="card-body">
                  <div class="title-row">
                    <h3 class="card-title">${row.manual_name_english}</h3>
                  </div>
                  <p class="meta">${row.manual_name_hindi}</p>
                  <div class="badges"><span class="badge">${row.category_name}</span></div>
                </div>
                <div class="card-footer">
                  <a href="<?= base_url() ?>${row.file_path}" target="_blank" class="btn">View</a>
                  <a href="<?= base_url() ?>${row.file_path}" download class="btn secondary">Download</a>
                </div>
              </article>`;
              cardsContainer.append(card);
            });
          },
          error: function(xhr, status, error) {
            console.error("Error fetching manuals:", error);
          }
        });
      }

      // Load all manuals on page load
      loadManuals();

      // On search button click
      $(".btn-toolbar button").on("click", function() {
        let selected = $("#userManualCategory").val(); // get selected values
        loadManuals(selected);
      });

    });
  </script>




</body>

</html>