    <div class="check-uncheck">
    <label id="Uncheck">
        <input type="checkbox" class="uncheckall"> Check All
    </label>
    </div>
    <div class="map-layer-check">
    <ul class="tree-menu" id="projectKmlLayers">
        <?php if (isset($nestedDataArray) && !empty($nestedDataArray)) {
        foreach ($nestedDataArray as $Dkey => $district) { ?>
            <li class="has-children open firstDistrictcheckedbox district-wise">
            <div class="checkbox-label">
                <input type="checkbox" class=" checkboxStatus districtIDs" name="districtID" value="<?= $district['district_id'] ?>" /> <span class="label-text"><?= $district['district_name'] ?></span>
                <i class="fa fa-chevron-down toggle-icon"></i>
            </div>
            <?php if (isset($district['agencies']) && !empty($district['agencies'])) {
                foreach ($district['agencies'] as $Akey => $agency) { ?>
                <ul class="submenu-agency">
                    <li class="has-children open firstAgencycheckedbox department-wise-list">
                    <div class="checkbox-label">
                        <input type="checkbox" class=" checkboxStatus agencyIDs" name="agencyID" value="<?= $agency['agency_id'] ?>" /> <span class="label-text"><?= $agency['agency_name'] ?></span>
                        <i class="fa fa-chevron-down toggle-icon"></i>
                    </div>
                    <?php if (isset($agency['projects']) && !empty($agency['projects'])) {
                        foreach ($agency['projects'] as $pkey => $project) { ?>
                        <ul class="submenu-agency submenu-project-name">
                            <li class="has-children firstProjectcheckedbox project-wise-list">
                            <div class="checkbox-label" title="<?= $project['project_title'] ?>"><input type="checkbox" class=" checkboxStatus projectIDs" name="projectID" value="<?= $project['project_id'] ?>" /> <span class="label-text"><?= $project['project_title'] ?></span>
                                <i class="fa fa-chevron-right toggle-icon"></i>
                            </div>
                            <?php if (isset($project['project_kmlData']) && !empty($project['project_kmlData'])) {
                                foreach ($project['project_kmlData'] as $kkey => $kmlData) { ?>
                                <ul class="map-submenu">
                                    <li class="kml-wise-list">
                                    <div class="checkbox-label"><input id="checkbox-<?= $kmlData->id ?>" type="checkbox" class=" checkboxStatus kmlIDs" name="kmlID" value="<?= $kmlData->id ?>" />
                                        <span class="label-text"><?= (trim($kmlData->name) != '') ? $kmlData->name : 'No name added to this KML.' ?></span>
                                    </div>
                                    </li>
                                </ul>
                            <?php  }
                            } ?>
                            </li>
                        </ul>
                    <?php  }
                    } ?>
                    </li>
                </ul>
            <?php  }
            } ?>
            </li>
        <?php }
        } ?>
    </ul>
    </div>

    <?php if (isset($defaultKmlArray) && !empty($defaultKmlArray)) { ?>
    <div class="default-laye-sec" id="allCategorySection">
        <h2 class="default-layer-btn" id="toggle-default-layer"><i class="fas fa-layer-group"></i>Default Layer</h2>
        <div class="bottom-default-panel" id="defautl-panel-view">
        <div class="header-title-panel">
            <h4 class="panel-title">Default Layer </h4>
            <span class="close-panel" id="close-default-layer"><i class="fas fa-times"></i></span>
        </div>
        <div class="check-uncheck">
            <label id="Uncheck">
            <input type="checkbox" class="uncheckallCategory"> Check All
            </label>
        </div>
        <?php foreach ($defaultKmlArray as $dkey => $defaultkml) { ?>
            <ul class="tree-menu custom_scrollbar default-layer-tree">
            <li class="has-children open district-wise firstCategorycheckedbox">
                <div class="checkbox-label">
                <input type="checkbox" class="checkboxStatus categoryIDs" name="categoryID" value="<?= $defaultkml->kml_category_id ?>"><span class="label-text"> <?= ucfirst($defaultkml->category_name) ?></span>
                <i class="fa fa-chevron-down toggle-icon"></i>
                </div>
                <?php if (isset($defaultkml->defaultKml) && !empty($defaultkml->defaultKml)) { ?>
                <ul class="submenu-agency">
                    <?php foreach ($defaultkml->defaultKml as $kKey => $kml) { ?>
                    <li class="category-kml-wise-list">
                        <div class="checkbox-label">
                        <input type="checkbox" class="checkboxStatus categoryKmlIDs" name="kmlID" value="<?= $kml->id ?>"> <span class="label-text"><?= ucfirst($kml->name) ?></span>
                        </div>
                    </li>
                    <?php } ?>
                </ul>
                <?php } ?>
            </li>
            </ul>
        <?php } ?>
        </div>
    </div>
    <?php } ?>
