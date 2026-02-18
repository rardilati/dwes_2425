<?php if (isset($this->mensaje_error)):?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>ERROR: </strong> <?= $this->mensaje_error; ?>
                <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close">          
        </div>
<?php endif;?>