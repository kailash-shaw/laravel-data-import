<?php

function encryptor($action, $string)
{
    $output = false;

    $encrypt_method = "AES-256-CBC";
    //pls set your unique hashing key
    $secret_key = 'thegame';
    $secret_iv = 'thisisasalt';

    // hash
    $key = hash('sha256', $secret_key);

    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    //do the encyption given text/string/number
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
    } elseif ($action == 'decrypt') {
        //decrypt the given text/string/number
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}

function encodeC($data)
{

    $data = encryptor('encrypt', $data);
    return $data;
}

function decodeC($data)
{
    $data = encryptor('decrypt', $data);
    return $data;
}

function pr($data, $die = true)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
    if ($die) {
        die();
    }
}




if (!function_exists('uploadFile')) {
    function uploadFile($file, $folder_name, $existing_file_name = null, $sizes = [])
    {
        $imgPath = public_path() . '/uploads/' . $folder_name;
        $image_name = null;

        $file_extension = $file->getClientOriginalExtension();
        $image_name = date('dmYHis') . '.' . $file_extension;
        $originalPath = $imgPath . '/original/';

        //check file typeJPG, PNG, GIF or WebP
        if (!is_null($file) && in_array(strtolower($file_extension), ['jpg', 'png', 'gif', 'webp'])) {
            #delete existing file
            if ((!empty($existing_file_name) || !is_null($existing_file_name)) && $existing_file_name !== '') {
                if (File::exists($originalPath . $existing_file_name)) {
                    unlink($originalPath . $existing_file_name);
                }
            }

            #create folder
            createFolder($originalPath);
            $file->move($originalPath, $image_name);

            $makeImake = Image::make($originalPath . $image_name);

            if (count($sizes) > 0) {
                foreach ($sizes as $key => $value) {
                    if ($key !== 'original') {
                        $path = $imgPath . '/' . $key . '/';

                        #delete existing file
                        if ((!empty($existing_file_name) || !is_null($existing_file_name)) && $existing_file_name !== '') {
                            if (File::exists($path . $existing_file_name)) {
                                unlink($path . $existing_file_name);
                            }
                        }

                        #create folder
                        createFolder($path);

                        $makeImake->resize(
                            implode(",", array_map('intval', $value)),
                            function ($constraint) {
                                $constraint->aspectRatio();
                                $constraint->upsize();
                            }
                        );


                        $makeImake->save($path . $image_name);
                    }
                }
            }

            # Free up memory
            $makeImake->destroy();
        } else {
            $file = $file->move($originalPath, $image_name);
        }
        return $image_name;
    }
}



function deleteImage($folder_name, $file_name, $sub_folder_name = ['original', 'preview', 'thumbnail'])
{

    $imgPath = public_path() . '/uploads/' . $folder_name;
    $existing_folder = $sub_folder_name;
    foreach ($existing_folder as $folder) {
        $path = $imgPath . '/' . $folder . '/' . $file_name;
        if (File::exists($path)) {
            unlink($path);
        }
    }
}
if (!function_exists('createFolder')) {
    function createFolder($path)
    {
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }
    }
}


if (!function_exists('mainMenuActive')) {
    function mainMenuActive($path)
    {

        // dd($path);
        return Request::is($path . '*') ? 'active' : '';
    }
}
if (!function_exists('listMenuActive')) {
    function listMenuActive($path)
    {
        return Request::is($path) ? 'active' : '';
    }
}
if (!function_exists('createMenuActive')) {
    function createMenuActive($path)
    {
        return Request::is($path . '/create') ? 'active' : '';
    }
}


if (!function_exists('editMenuActive')) {
    function editMenuActive($path)
    {
        return Request::is($path . '*/edit') ? 'active' : '';
    }
}



function sendUserMail($email_template = 'MailSample', $userData = array())
{
    Mail::send('mail.' . $email_template, ['data' => $userData['content']], function ($m) use ($userData) {
        $m->from($userData['from'], $userData['fromName']);
        $m->to($userData['to'], $userData['toName'])->subject($userData['subject']);
    });

    return true;
}

function urlGeneratorString($title)
{
    $new_data = str_replace("'", "", $title);
    $new_data = preg_replace('/[^\p{L}\p{N}]/u', '-', $new_data);
    $string = str_replace(' ', '-', strtolower($new_data));
    return strtolower($string . ".html");
}



function input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function ordinal($number)
{
    $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
    if ((($number % 100) >= 11) && (($number % 100) <= 13))
        return $number . 'th';
    else
        return $number . $ends[$number % 10];
}
function ordinalSuffix($n)
{
    return $n . date('S', mktime(1, 1, 1, 1, ((($n >= 10) + ($n >= 20) + ($n == 0)) * 10 + $n % 10)));
}



function getMonth()
{
    $month = [];
    for ($i = 0; $i < 12; $i++) {
        $time = strtotime(sprintf('%d months', $i));
        $label = date('F', $time);
        $value = date('n', $time);
        $month[$value] = $label;
    }
    ksort($month);
    //dd($month);
    return $month;
}

function getDay($day_no = 31)
{
    $day = [];
    for ($i = 1; $i <= $day_no; $i++) {
        $day[$i] = $i;
    }
    return $day;
}

function getYear()
{
    $year = [];
    for ($i = date("Y"); $i >= 1900; $i--) {
        $year[$i] = $i;
    }
    return $year;
}


function generateInvoiceNumber($id)
{

    try {

        //$user_id = $id; //user id
        $id_lenth = strlen($id);
        $stamp = mt_rand(2, 100);
        $random_id_length = 6 - $id_lenth;
        $paymentreferenceno = hexdec(uniqid(rand(), 1));
        $paymentreferenceno = strip_tags(stripslashes($paymentreferenceno));
        $paymentreferenceno = str_replace(".", "", $paymentreferenceno);
        $paymentreferenceno = str_replace("E", "$stamp", $paymentreferenceno);
        $paymentreferenceno = str_replace("+", "9", $paymentreferenceno);
        $paymentreferenceno = strrev(str_replace("/", "", $paymentreferenceno));
        $paymentreferenceno = substr($paymentreferenceno, 0, $random_id_length);
        $paymentreference_no = $paymentreferenceno . $id; //payment reference no

        //Save in your database
        $paymentreference_no;

        return "IN" . $paymentreference_no;
    } catch (\Exception $e) {
        dd($e);
    }
}
