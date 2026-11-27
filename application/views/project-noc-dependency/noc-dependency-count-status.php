 <div class="card-wrapper noc__wrapper__card mb-3">
                    <div class="card__list">
                        <div class="single__card card__view card-bg-primary">
                            <ul class="noc__pending__list">
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">Total</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->total_noc ?? 0; ?></span>

                                    </a>
                                </li>
                            </ul>
                            <div class="card-icon">
                                <i class="fas fa-chart-pie"></i> 
                            </div>
                        </div>
                        <div class="single__card card__view card-bg-success">
                            <ul class="noc__pending__list">
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">Completed</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->completed_count ?? 0;?></span>

                                    </a>
                                </li>
                            </ul>
                             <div class="card-icon"> 
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="noc__pending__card card__view card-bg-warning">
                            <ul class="noc__pending__list">
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">Pending</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_count ?? 0;?></span>

                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">1–15 Days</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_1_15_days ?? 0;?></span>

                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">16–30 Days</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_16_30_days ?? 0;?></span>


                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">31–60 Days</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_31_60_days ?? 0;?></span>


                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">Above 60 Days</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_above_60_days ?? 0 ;?></span>
                                    </a>
                                </li>
                                 <li>
                                    <a href="javascript:void(0);">
                                        <span class="noc__pending__label">Application Date Pending</span>
                                        <span class="noc__pending__count"><?= $nocDependencyCount->pending_without_due_date ?? 0;?></span>
                                    </a>
                                </li>
                            </ul>
                            <!-- <div class="card-icon"> 
                                <i class="fas fa-clock"></i>
                            </div> -->
                        </div>
                    </div>

                </div>
