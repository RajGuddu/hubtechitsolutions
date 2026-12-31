<?=$this->extend("admin/_layout/master") ?>
<?=$this->section("content") ?>
    <div class="content-wrapper">
        <div class="row flex-grow">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card card-rounded">
                    <div class="card-body">
                    <h4 class="card-title">Update Setting</h4>
                    <?php if(session()->getFlashdata('message') !== NULL){
                        echo alertBS(session()->getFlashdata('message'),session()->getFlashdata('type'));
                    } ?>
                    <!-- <p class="card-description">
                        Basic form elements
                    </p> -->
                    <form autocomplete="off" action="<?=base_url('/admin/setting') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field(); ?>
                        <div class="row">
                            <h4 class="py-2 text-danger">Setting for website front panel</h4>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input class="form-control" type="text" id="name" name="name" value="<?=$settings->name ?>" >
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input class="form-control" type="text" id="email" name="email" value="<?=$settings->email ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input class="form-control" type="text" id="phone" name="phone" value="<?=$settings->phone ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input class="form-control" type="text" id="address" name="address" value="<?=$settings->address ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="website">Website</label>
                                    <input class="form-control" type="text" id="website" name="website" value="<?=$settings->website ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facebook_link">facebook_link</label>
                                    <input class="form-control" type="text" id="facebook_link" name="facebook_link" value="<?=$settings->facebook_link ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="twitter_link">twitter_link</label>
                                    <input class="form-control" type="text" id="twitter_link" name="twitter_link" value="<?=$settings->twitter_link ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="linkedin_link">linkedin_link</label>
                                    <input class="form-control" type="text" id="linkedin_link" name="linkedin_link" value="<?=$settings->linkedin_link ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="youtube_link">youtube_link</label>
                                    <input class="form-control" type="text" id="youtube_link" name="youtube_link" value="<?=$settings->youtube_link ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="instagram_link">instagram_link</label>
                                    <input class="form-control" type="text" id="instagram_link" name="instagram_link" value="<?=$settings->instagram_link ?>" >
                                </div>
                            </div>
                            <h4 class="py-2 text-danger">Corporate Office Details:</h4>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="co_address">Co Address</label>
                                    <input class="form-control" type="text" id="co_address" name="co_address" value="<?=$settings->co_address ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="co_phone">Co Phone</label>
                                    <input class="form-control" type="text" id="co_phone" name="co_phone" value="<?=$settings->co_phone ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="co_email">Co Email</label>
                                    <input class="form-control" type="text" id="co_email" name="co_email" value="<?=$settings->co_email ?>" >
                                </div>
                            </div>
                            
                            
                            <h4 class="py-2 text-danger">Internship Student Notification:</h4>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="intern_notice">Marquee Line-1</label>
                                    <textarea class="form-control" id="intern_notice" name="intern_notice" rows="5"><?=$settings->intern_notice ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="notice2">Marquee Line-2</label>
                                    <textarea class="form-control" id="notice2" name="notice2" rows="5"><?=$settings->notice2 ?></textarea>
                                </div>
                            </div>
                            
                            
                        </div>
                        
                        <?php if(is_privilege(6,2)){ ?>
                        <button type="submit" class="btn btn-success waves-effect waves-light m-r-3">Update</button>
                        <?php } ?>
                        <!--<button type="reset" class="btn btn-primary waves-effect waves-light m-r-3">Reset</button>-->
                        <a href="<?=base_url('/admin') ?>" class="btn btn-warning waves-effect waves-light m-r-3" role="button">Back</a>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?=$this->endSection()?>