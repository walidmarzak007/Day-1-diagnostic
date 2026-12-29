<?php

function formatPrix($centimes){

return number_format($centimes / 100,2,',','').'MAD';
    }
echo formatPrix (8000);
