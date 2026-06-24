<?php
// Dashboard wrapper: render the actual main dashboard view.
echo view('Teacher/Dashboard/main', isset($data) ? $data : []);

