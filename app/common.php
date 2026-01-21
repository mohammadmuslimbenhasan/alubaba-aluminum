<?php
// 应用公共文件
use app\model\Certificate as CertificateModel;
use think\Image;

// 随机抽取一个数组内的值
function get_random_value(array $array)
{
    if (empty($array)) {
        return null;
    }
    
    $randomKey = array_rand($array);
    $data['key'] = $randomKey;
    $data['value'] = $array[$randomKey];
    return $data;
}
// 将数据打印到根目录下的/log.txt
function slog($data, $type = 9){
    if ($type == 0) {
        $texturl = '/log.txt'; // txt文件保存路径
        $filePath = $_SERVER['DOCUMENT_ROOT'] . $texturl;
        if (file_exists($filePath)) {
            $newContent = "";
            // 写回文件
            file_put_contents($filePath, $newContent);
        } else {
            // 写新文件
            file_put_contents($filePath, $text);
        }
    }elseif ($type == 1) {
        $text = '---------------------------------------------------------------------------' . "\r\n";
        $text .= date('Y-m-d H:i:s') . "\r\n";
        $text .= var_export($data, true) . "\r\n";
        $text .= '---------------------------------------------------------------------------' . "\r\n". "\r\n";
        $texturl = '/log.txt'; // txt文件保存路径
        $filePath = $_SERVER['DOCUMENT_ROOT'] . $texturl;
        // 检查文件是否存在
        if (file_exists($filePath)) {
            // 将新内容添加到现有内容之后
            $newContent = $text;
            // 写回文件
            file_put_contents($filePath, $newContent, FILE_APPEND);
        } else {
            // 写新文件
            file_put_contents($filePath, $text);
        } 
    }else{
        $text = '---------------------------------------------------------------------------' . "\r\n";
        $text .= date('Y-m-d H:i:s') . "\r\n";
        $text .= var_export($data, true) . "\r\n";
        $text .= '---------------------------------------------------------------------------' . "\r\n". "\r\n";
        $texturl = '/log.txt'; // txt文件保存路径
        $filePath = $_SERVER['DOCUMENT_ROOT'] . $texturl;
        // 检查文件是否存在
        if (file_exists($filePath)) {
            // 读取现有内容
            $existingContent = file_get_contents($filePath);
            // 将新内容添加到现有内容之前
            $newContent = $text . $existingContent;
            // 写回文件
            file_put_contents($filePath, $newContent);
        } else {
            // 写新文件
            file_put_contents($filePath, $text);
        }
    } 
};
// 生成图片
function makeimg($item)
{
    // 获取模板图片位置
    $m_dest = $_SERVER['DOCUMENT_ROOT'] . $item['category']['litpic'];
    // 打开要加水印的图片
    $image = Image::open($m_dest);
    // 返回图片的宽度
    $width = $image->width();
    // 返回图片的高度
    $height = $image->height();
    // 返回图片的类型
    $type = $image->type();
    // 返回图片的mime类型
    $mime = $image->mime();
    // 返回图片的尺寸数组 0 图片宽度 1 图片高度
    $size = $image->size();
    // 设置保存位置
    $dir = $_SERVER['DOCUMENT_ROOT'] .'/cert/'.date('Ym').'/';
    if(!file_exists($dir)){
        mkdir($dir, 0777);
    }
    $save =  '/cert/'.date('Ym').'/'. date('Ym') . $item['id'] .'.'. $type;
    $path = $_SERVER['DOCUMENT_ROOT'] . $save;   
    if ($item['number'] != null) {
        $image1 = $image->text($item['number'], $_SERVER['DOCUMENT_ROOT'] . '/static/ttf/Regular.otf', 20, '#c90103', [1322,146])->save($path,$type,100);
    }
    if ($item['name'] != null) {
        // 姓名坐标转换 汉字高度45，宽度48，距离右侧冒号左侧20px;距离冒号中心上方27px
        $namezb = explode(',', $item['category']['namezb']);
        $len = mb_strlen($item['name']);
        $nameleft = $namezb[0] - 48 * $len;
        $nametop = $namezb[1];
        $image1 = $image->text($item['name'], $_SERVER['DOCUMENT_ROOT'] . '/static/ttf/Regular.otf', 36, '#c90103', [$nameleft,$nametop])->save($path,$type,100); 
    }
    if ($item['unit'] != null) {
        $image1 = $image->text($item['unit'], $_SERVER['DOCUMENT_ROOT'] . '/static/ttf/Heavy.otf', 36, '#c90103', Image::ZDY1)->save($path,$type,100);
    }
    if ($item['level'] != null) {
        $image1 = $image->text($item['level'], $_SERVER['DOCUMENT_ROOT'] . '/static/ttf/Heavy.otf', 80, '#c90103', Image::ZDY2)->save($path,$type,100);
    }
    
    // 文件生成后修改数据库
    $newc['litpic'] = $save;
    $newc['status'] = 2;
    CertificateModel::where('id', $item['id'])->update($newc);
}
// 工单状态
function workstatus(){
    $data[1] = '待完成';
    $data[2] = '已完成';
    $data[3] = '已确认';
    $data[4] = '已取消';
    return $data;
}
// 获取env-sys
function getsys(){
    $data['title'] = env('sys.title');
    $data['login'] = env('sys.login');
    $data['cmsname'] = env('sys.cmsname');
    $data['usertitle'] = env('sys.usertitle');
    $data['userlogin'] = env('sys.userlogin');
    return $data;
}
// 成功返回数据
function data_success($msg = '', $data = [], $code = 1, $show = 1){
    $result = [
        'code' => $code,
        'msg' => $msg,
        'data' => $data,
        'show' => $show,
    ];
    return $result;
}
// 失败返回数据
function data_error($msg = '', $data = [], $code = 0, $show = 1){
    $result = [
        'code' => $code,
        'msg' => $msg,
        'data' => $data,
        'show' => $show,
    ];
    return $result;
}
// 矫正栏目url格式
function urlformat(string $url = null){
    if ($url != null) {
        // 删除末尾空格
        $url = trim($url);
        // 空格变为-
        $url = str_replace(' ','_',$url);
        // -变为_
        $url = str_replace('-','_',$url);
        // 仅保留英文数字和_
        $url = preg_replace('/[^a-zA-Z0-9_]/', '', $url);
        // 大写转小写
        $url = strtolower($url);
        // 两个_变一个_
        $url = str_replace('____','_',$url);
        $url = str_replace('___','_',$url);
        $url = str_replace('__','_',$url);
    }
    return $url;        
}
// 类型检测
function idtype($data){
    $c = is_numeric($data);
    $d = is_int($data);
    dump($c);
    dump($d);
    die;
    // return true;
}
// 从缓存中获value值
function getcachevalue($key = ''){
    $token = Request::header('token');
    if (!$token) {
        throw new \think\Exception('非法请求', 10001);
    }
    $value = Cache::get($token);
    if (!$value) {
        throw new \think\Exception('token无效或者不存在', 10002);
    }
    if (!is_array($value)) {
        $value = json_decode($value, ture);
    }
    if ($key == null) {
        return $value;
    }else{
        if (isset($value[$key])) {
            return $value[$key];
        }else{
            throw new \think\Exception('您获取的键值无效', 10003);
        } 
    }
}
/*用于根据指定字段排序二维数组，保留原有键值
 *$arr---------输入二维数组
 *$var---------要排序的字段名
 */
function Arrsort($arr, $var){
    $tmp=array();
    $rst=array();
    foreach($arr as $key=>$trim){
        $tmp[$key] = $trim[$var];
    }
    arsort($tmp);
    $i=0;
    foreach($tmp as $key1=>$trim1){
        $rst[$i] = $arr[$key1];
        $i++;
    }
    return $rst;
}
// 验证手机号是否正确
function isPhone($mobile_number){
    $reg_exs = [
            '/^1[0-9]{10}$/',//接受所有以1开头的11位数字，不区分移动、联通、电信
            '/^(13[4-9]|14[7-8]|15[0-2,7-9]|166|17[2-8]|18[2-4,7-8]|19[8,9])d{8}$/',//接受所有移动手机号码
            '/^(13[0-2]|15[5-6]|17[56]|18[5-6]|145|166)d{8}$/',//接受所有联通手机号码
            '/^(133|153|170[0-2]|173|177|180|181|189|199)d{8}$/'//接受所有电信手机号码
            ];
    foreach($reg_exs as $reg_ex){
        if(preg_match($reg_ex, $mobile_number)){
            return true;
        }
    }
    return false;
}
// 仅保存数字
function getnum($str){
    $str=trim($str);
    if (!empty($str)) {
        $key    = ['0','1','2','3','4','5','6','7','8','9'];
        $number = '';
        for ($i = 0;$i < strlen($str);$i++) {
            if (in_array($str[$i],$key)){
                $number .= $str[$i];
            }
        }
    }
    return $number;
}
// excel文件日期获取
function get_excel_time($excel_date)
{
    $pattern = '/^d{4}-d{2}-d{2} d{2}:d{2}:d{2}$/'; //日期格式正则
    if (empty($excel_date)) {
        return time();
    } elseif (is_numeric($excel_date)) {
        return ($excel_date - 25569) * 86400 - 28800;
    } elseif (preg_match($pattern, $excel_date)) {
        return strtotime($excel_date);
    } else {
        return time();
    }
}
// 引入http请求（飞鹅打印使用）
// include 'HttpClient.class.php';

// 飞鹅打印主函数+签名
// 主函数
// $feie['USER'] = '842010953@qq.com'; //*必填*：飞鹅云后台注册账号
// $feie['UKEY'] = 'uGwxxDUcYuw3Sfcf'; //*必填*: 飞鹅云后台注册账号后生成的UKEY 【备注：这不是填打印机的KEY】
// $feie['SN'] = '922621535';          //*必填*：打印机编号，必须要在管理后台里添加打印机或调用API接口添加之后，才能调用API
// $feie['KEY'] = 'njdjpp55';          //*选填*：打印机KEY
// $feie['IP'] = 'api.feieyun.cn';     //接口路径
// $feie['PORT'] = '80';               //接口IP端口
// $feie['PATH'] = '/Api/Open/';       //接口路径
function printMsg($feie,$content,$times = 1){
  $time = time();         //请求时间
  $msgInfo = array(
    'user'=>$feie['USER'],
    'stime'=>$time,
    'sig'=>signature($time,$feie),
    'apiname'=>'Open_printMsg',
    'sn'=>$feie['SN'],
    'content'=>$content,
    'times'=>$times//打印次数
  );
  // 使用默认http请求
  // $client = new HttpClient($feie['IP'],$feie['PORT']);
  // if(!$client->post($feie['PATH'],$msgInfo)){
  //   echo 'error';
  // }else{
  //   //服务器返回的JSON字符串，建议要当做日志记录起来
  //   $result = $client->getContent();
  //   echo $result;
  // }
  // 使用自己封装的http
  $url = 'api.feieyun.cn' . $feie['PATH'];
  $ret = post_request($url, $msgInfo);
  return $ret;
}
/**
 * [signature 生成签名]
 * @param  [string] $time [当前UNIX时间戳，10位，精确到秒]
 * @return [string]       [接口返回值]
 */
function signature($time,$feie){
  return sha1($feie['USER'].$feie['UKEY'].$time);//公共参数，请求公钥
}
// 生成token
function gettoken($data){
    $time = time();
    $str = MD5('xiehanzhao');
    $token = MD5($data.$time.$str);
    return $token;
}
// 生成随机字符串
function getstring($number){
    $str="ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz";
    $key = "";
    $max = strlen($str) - 1;
    for($i=0;$i<$number;$i++)
     {
         $key .= $str[mt_rand(0, $max)];
     }
     return $key;
}
// 汉字字符串转数组
function hanziarr($data)
{
    $length = mb_strlen($data, 'utf-8');
    $arr = [];
    for ($i=0; $i<$length; $i++)  
    {
        $arr[] = mb_substr($data, $i, 1, 'utf-8');    
    }
    return $arr;
}
// 带head的httppost请求
function http($url, $data, $appcode=null)
{
    $process = curl_init($url);

    $headers = array();
    // array_push($headers, "Authorization:APPCODE " . $appcode);
    array_push($headers, "Content-Type".":"."application/json; charset=UTF-8");
    curl_setopt($process, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($process, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($process, CURLOPT_HEADER, FALSE);
    curl_setopt($process, CURLOPT_TIMEOUT, 600);
    curl_setopt($process, CURLOPT_POST, TRUE);
    curl_setopt($process, CURLOPT_POSTFIELDS, $data);
    curl_setopt($process, CURLOPT_RETURNTRANSFER, TRUE);
    $content = curl_exec($process);
    curl_close($process);

    return $content;
}
// HTTP请求（支持HTTP/HTTPS，支持GET/POST）
function post_request($url, $data = null)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($curl, CURLOPT_POST, 1);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    $output = curl_exec($curl);
    curl_close($curl);
    return $output;
}
function get_request($url)
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE);
    $output = curl_exec($curl);
    curl_close($curl);
    return $output;
}

// 当前时间
function tm(){
    return date('Y年m月d日 H时i分s秒', time());
}
// 时间格式化
function nowDate($format = 'Y-m-d H:i:s'){
    return date($format, time());
}
// 字符串截取
function cut($begin, $end, $str){
    $b = mb_strpos($str, $begin) + mb_strlen($begin);
    $e = mb_strpos($str, $end) - $b;
    return mb_substr($str, $b, $e);
}
// 仿随手记获取星期
function get_week_ssj($date){
    //强制转换日期格式
    // $date_str=date('Y-m-d',strtotime($date));
    $date_str=date('Y-m-d',$date);
    //封装成数组
    $arr=explode("-", $date_str);
    //参数赋值
    //年
    $year=$arr[0];
    //月，输出2位整型，不够2位右对齐
    $month=sprintf('%02d',$arr[1]);
    //日，输出2位整型，不够2位右对齐
    $day=sprintf('%02d',$arr[2]);
    //时分秒默认赋值为0；
    $hour = $minute = $second = 0;   
    //转换成时间戳
    $strap = mktime($hour,$minute,$second,$month,$day,$year);
    //获取数字型星期几
    $number_wk=date("w",$strap);
    //自定义星期数组
    $weekArr=array("周日","周一","周二","周三","周四","周五","周六");
    //获取数字对应的星期
    return $weekArr[$number_wk];
}
/**
 * del_dir()
 * 循环删除目录和文件
 * @param string $dir_name
 * @return bool
 */
function del_dir($dir) {
    if(is_dir($dir)){
        $dh=opendir($dir);
        while ($file=readdir($dh)) {
            if($file!="." && $file!="..") {
                $fullpath=$dir."/".$file;
                if(!is_dir($fullpath)) {
                    @unlink($fullpath);
                } else {
                    del_dir($fullpath);
                }
            }
        }
        closedir($dh);
        if(rmdir($dir)) {
        return true;
        } else {
            return false;
        }
    }
    return true;
}
//文章栏目面包屑导航
use app\model\Arctype as ArctypeModel;
function positionarctype($cid){//传递当前栏目id
    static $pos=array();//创建接受面包屑导航的数组
    if(empty($pos)){//哦，这个就比较重要了，如果需要把当前栏目也放到面包屑导航中的话就要加上
        $cates=ArctypeModel::field('id,title,pid')->find($cid);
        $pos[]=$cates;
    }
    $data=ArctypeModel::field('id,title,pid')->select();//所有栏目信息
    $cates=ArctypeModel::field('id,title,pid')->find($cid);//当前栏目信息
    foreach ($data as $k => $v) {
        if($cates['pid']==$v['id']){
            $pos[]=$v;
            positionarctype($v['id']);
        }
    }
    return array_reverse($pos);
}
/**
 * 系统邮件发送函数
 * @param string $tomail 接收邮件者邮箱
 * @param string $subject 邮件主题
 * @param string $content 邮件内容
 * @param string $attachment 附件列表
 * @return boolean
 */
function send_mail($tomail, $subject = '', $content = '', $attachment = null) {
    $mail = new PHPMailer\PHPMailer\PHPMailer();           //实例化PHPMailer对象
    $mail->CharSet = 'UTF-8';           //设定邮件编码，默认ISO-8859-1
    $mail->IsSMTP();                    // 设定使用SMTP服务
    $mail->SMTPDebug = 0;               // SMTP调试功能 0=关闭 1 = 错误和消息 2 = 消息
    $mail->SMTPAuth = true;             // 启用 SMTP 验证功能
    $mail->SMTPSecure = 'ssl';          // 使用安全协议
    $mail->Host = "smtp.qq.com"; // SMTP 服务器
    $mail->Port = 465;                  // SMTP服务器的端口号
    $mail->Username = "491607119@qq.com";    // SMTP服务器用户名
    $mail->Password = "sgtuexjvbugubhji";     // SMTP服务器密码
    $mail->SetFrom('491607119@qq.com');// 设置发件人邮箱地址 同登录账号
    $replyEmail = '';                   //留空则为发件人EMAIL
    $replyName = '';                    //回复名称（留空则为发件人名称）
    $mail->AddReplyTo($replyEmail, $replyName);
    $mail->Subject = $subject;
    $mail->MsgHTML($content);
    $mail->AddAddress($tomail);
    if (is_array($attachment)) { // 添加附件
        foreach ($attachment as $file) {
            is_file($file) && $mail->AddAttachment($file);
        }
    }
    return $mail->Send();
}
// 检测是否是手机访问
function isMobile()
{
    // 如果有HTTP_X_WAP_PROFILE则一定是移动设备
    if (isset ($_SERVER['HTTP_X_WAP_PROFILE']))
        return true;

    // 如果via信息含有wap则一定是移动设备,部分服务商会屏蔽该信息
    if (isset ($_SERVER['HTTP_VIA']))
    {
        // 找不到为flase,否则为true
        return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
    }
    // 脑残法，判断手机发送的客户端标志,兼容性有待提高
    if (isset ($_SERVER['HTTP_USER_AGENT']))
    {
        $clientkeywords = array ('nokia','sony','ericsson','mot','samsung','htc','sgh','lg','sharp','sie-','philips','panasonic','alcatel','lenovo','iphone','ipod','blackberry','meizu','android','netfront','symbian','ucweb','windowsce','palm','operamini','operamobi','openwave','nexusone','cldc','midp','wap','mobile');
        // 从HTTP_USER_AGENT中查找手机浏览器的关键字
        if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT'])))
            return true;
    }
    // 协议法，因为有可能不准确，放到最后判断
    if (isset ($_SERVER['HTTP_ACCEPT']))
    {
        // 如果只支持wml并且不支持html那一定是移动设备
        // 如果支持wml和html但是wml在html之前则是移动设备
        if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html'))))
        {
            return true;
        }
    }
    return false;
}
// // 立安设备对接
use GuzzleHttp\Client;
function get_la($url, $data = [])
{
    $headers = [
        'Accept' => 'application/json',
        'Content-Type' => 'application/json; charset=UTF-8',
        'x-sign-key' => env('KEY'),
        'x-sign-iv' => env('IV'),
        'x-sign-signature' => md5str($data)
    ];
    $client = new Client(['timeout' => 5, 'verify' => false]);
    $response = $client->get($url, ['headers' => $headers , 'json'  => $data]);
    return json_decode($response->getBody(),true);
}
function md5str($data)
{
    $str['method'] ='GET';
    $str['contentMD5'] = strtoupper(md5(json_encode($data)));
    // halt($str);
    $str['timestamp'] = time() * 1000;
    return encrypt($str);
}
// // AES/CBC/PKCS5Padding 加密
function encrypt($data)
{
    $key = env('KEY');
    $iv = substr(env('IV'), 0, 16);
    return base64_encode(openssl_encrypt(json_encode($data), 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv));
}
/**
 * 数组对象转字符串
 */
function mixedToStr($param){
    return is_array($param) || is_object($param) ? json_encode($param, JSON_UNESCAPED_UNICODE) : $param;
}
// 生成二维码
function phpqrcode()
{
    // 引入生成二维码的类库
    include EXTEND_PATH . 'phpqrcode/phpqrcode.php';
    // 设置保存二维码文件路径
    // $code = '/erweima/'.mt_rand(100000000,999999999).'.png';
    $code = '/erweima/'.time().mt_rand(100,999).'.png';
    $qrcode = PUBLIC_PATH . $code;
    //二维码带的参数$url
    $url = "http://www.baidu.com";
    $level = 'L';  //容错级别
    // 大小及边距1-1:31,
    $size = 10; //生成图片大小(29*设定值)
    $margin = 2; //边距
    //生成二维码的函数-s
    \QRcode::png($url, $qrcode, $level, $size, $margin);
    // 获取二维码的图片信息
    echo ' <img src="'.$code.'" alt="">';
}
// 二维码和图片合并
function phpqrcodeimg()
{
    // 背景图路径   
    $backPath = PUBLIC_PATH . '/erweima/1.png';
    
    // $backPath = str_replace('\\', '/', $backPath);
    dump($backPath);
    // dump($ss);die;
    // 获取背景图信息imagecreatefromstring — 从字符串中的图像流新建一图像
    $back = imagecreatefromstring(file_get_contents($backPath));
    list($backWidth, $backHight, $backType) = getimagesize($backPath); //getimagesize — 取得图像大小
    // 引入生成二维码的类库
    include EXTEND_PATH . 'phpqrcode/phpqrcode.php';
    // 设置保存二维码文件路径
    $code = '/erweima/002.png';
    $qrcode = PUBLIC_PATH . $code;
    //二维码带的参数$url
    $url = "http://www.baidu.com";
    //生成二维码的函数
    \QRcode::png($url, $qrcode, 'Q');
    // 获取二维码的图片信息
    $qrcodeImg = imagecreatefromstring(file_get_contents($qrcode));
    list($qrcodeWidth, $qrcodeHight, $qrcodeType) = getimagesize($qrcode);
    /** 背景图片合成imagecopymerge() 函数用于拷贝并合并图像的一部分
    imagecopymerge( resource dst_im, resource src_im, int dst_x, int dst_y, int src_x, int src_y, int 
    src_w, int src_h, int pct )
    参数说明:
    dst_im 目标图像
    src_im 被拷贝的源图像
    dst_x 目标图像开始 x 坐标
    dst_y 目标图像开始 y 坐标，x,y同为 0 则从左上角开始
    src_x 拷贝图像开始 x 坐标
    src_y 拷贝图像开始 y 坐标，x,y同为 0 则从左上角开始拷贝
    src_w （从 src_x 开始）拷贝的宽度
    src_h （从 src_y 开始）拷贝的高度
    pct 图像合并程度，取值 0-100 ，当 pct=0 时，实际上什么也没做，反之完全合并 
    **/
    imagecopymerge($back, $qrcodeImg, 150, 100, 0, 0, $qrcodeWidth, $qrcodeHight, 100);
    // 输出图像
    imagepng($back,PUBLIC_PATH.'/erweima/hecheng_erweima.png');
    // 销毁
    imagedestroy($back);
    imagedestroy($qrcodeImg);
    echo ' <img src="/erweima/hecheng_erweima.png" alt="">';
}
// 二维码和图片文字合并
function phpqrcodeimgtext()
{
    // 背景图路径   
    $backPath = PUBLIC_PATH . '/erweima/1.png';
    // 获取背景图信息imagecreatefromstring — 从字符串中的图像流新建一图像
    $back = imagecreatefromstring(file_get_contents($backPath));
    list($backWidth, $backHight, $backType) = getimagesize($backPath); //getimagesize — 取得图像大小
    //字体引入
    $font = PUBLIC_PATH . '/static/ttf/ping.ttf';
    $black = imagecolorallocate($back, 0, 0, 0); //字体颜色 RGB
    $textContent = '百度一下'; //字体内容
    $fontSize = 20; //字体大小
    $circleSize = 0; //旋转角度
    $left = 150;//左边距
    $top = 200; //顶边距
    // 文字和图片组合
    imagefttext($back, $fontSize, $circleSize, $left, $top, $black, $font, $textContent);
    // 引入生成二维码的类库
    include EXTEND_PATH . 'phpqrcode/phpqrcode.php';
    // 设置保存二维码文件路径
    $code = '/erweima/003.png';
    $qrcode = PUBLIC_PATH . $code;
    //二维码带的参数$url
    $url = "http://www.baidu.com";
    //生成二维码的函数
    \QRcode::png($url, $qrcode, 'Q');
    // 获取二维码的图片信息
    $qrcodeImg = imagecreatefromstring(file_get_contents($qrcode));
    list($qrcodeWidth, $qrcodeHight, $qrcodeType) = getimagesize($qrcode);
    /** 背景图片合成imagecopymerge() 函数用于拷贝并合并图像的一部分
    imagecopymerge( resource dst_im, resource src_im, int dst_x, int dst_y, int src_x, int src_y, int 
    src_w, int src_h, int pct )
    参数说明:
    dst_im 目标图像
    src_im 被拷贝的源图像
    dst_x 目标图像开始 x 坐标
    dst_y 目标图像开始 y 坐标，x,y同为 0 则从左上角开始
    src_x 拷贝图像开始 x 坐标
    src_y 拷贝图像开始 y 坐标，x,y同为 0 则从左上角开始拷贝
    src_w （从 src_x 开始）拷贝的宽度
    src_h （从 src_y 开始）拷贝的高度
    pct 图像合并程度，取值 0-100 ，当 pct=0 时，实际上什么也没做，反之完全合并 
    **/
    imagecopymerge($back, $qrcodeImg, 150, 60, 0, 0, $qrcodeWidth, $qrcodeHight, 100);
    // 输出图像
    imagepng($back,PUBLIC_PATH.'/erweima/hecheng_erweima.png');
    // 销毁
    imagedestroy($back);
    imagedestroy($qrcodeImg);
    echo ' <img src="/erweima/hecheng_erweima.png" alt="">';
}
// 识别身份证，图片转base64
function img_base64($path){
    //对path进行判断，如果是本地文件就二进制读取并base64编码，如果是url,则返回
    $img_data="";
    if (substr($path,0,strlen("http")) === "http"){
        $img_data = $path;
    }else{
        if($fp = fopen($path, "rb", 0)) {
            $binary = fread($fp, filesize($path)); // 文件读取
            fclose($fp);
            $img_data = base64_encode($binary); // 转码
        }else{
            printf("%s 图片不存在",$img_path);
        }
    }
    return $img_data;
}
/**
 * 加密解密
 * 时间：2020-9-17
 * @param string $value 被加密解密内容
 * @param int type 0:加密 1:解密 
 * @return string
 */
function encryption($value, $type = 0)
{
    $key = config('encryption_key');;
    if ($type == 0) { //加密
        return str_replace('=', '', base64_encode($value ^ $key));
    }else{ //解密
        return base64_decode($value) ^ $key;
    }
}
/**
 * 字符串加密、解密函数
 * 加密：enCode($id]);
 * 解密：ode($id, 'DECODE');
 * @param   string  $txt        字符串
 * @param   string  $operation  ENCODE为加密，DECODE为解密，可选参数，默认为ENCODE，
 * @param   string  $key        密钥：数字、字母、下划线
 * @param   string  $expiry     过期时间
 * @return  string
 */
function enCode($string, $operation = 'ENCODE', $key = '', $expiry = 0) {
    if(!$string){
        return '';
    }
    $ckey_length = 4;
    $key = md5($key != '' ? $key : 'school');
    $keya = md5(substr($key, 0, 16));
    $keyb = md5(substr($key, 16, 16));
    $keyc = $ckey_length ? ($operation == 'DECODE' ? substr($string, 0, $ckey_length): substr(md5(microtime()), -$ckey_length)) : '';

    $cryptkey = $keya.md5($keya.$keyc);
    $key_length = strlen($cryptkey);

    $string = $operation == 'DECODE' ? base64_decode(strtr(substr($string, $ckey_length), '-_', '+/')) : sprintf('%010d', $expiry ? $expiry + time() : 0).substr(md5($string.$keyb), 0, 16).$string;
    $string_length = strlen($string);

    $result = '';
    $box = range(0, 255);

    $rndkey = array();
    for($i = 0; $i <= 255; $i++) {
        $rndkey[$i] = ord($cryptkey[$i % $key_length]);
    }

    for($j = $i = 0; $i < 256; $i++) {
        $j = ($j + $box[$i] + $rndkey[$i]) % 256;
        $tmp = $box[$i];
        $box[$i] = $box[$j];
        $box[$j] = $tmp;
    }

    for($a = $j = $i = 0; $i < $string_length; $i++) {
        $a = ($a + 1) % 256;
        $j = ($j + $box[$a]) % 256;
        $tmp = $box[$a];
        $box[$a] = $box[$j];
        $box[$j] = $tmp;
        $result .= chr(ord($string[$i]) ^ ($box[($box[$a] + $box[$j]) % 256]));
    }

    if($operation == 'DECODE') {
        if((substr($result, 0, 10) == 0 || substr($result, 0, 10) - time() > 0) && substr($result, 10, 16) == substr(md5(substr($result, 26).$keyb), 0, 16)) {
            return substr($result, 26);
        } else {
            return '';
        }
    } else {
        return $keyc.rtrim(strtr(base64_encode($result), '+/', '-_'), '=');
    }
}
// 获取小马哥签名
function getSign($data){
    $stringA = ASCII($data);
    $stringB = $stringA."&36fa8a755c174cb0845c03511c4869c587fc5cd4";
    $StringSignTemp = strtolower($stringB);
    return strtoupper(MD5($StringSignTemp));
}
//自定义ascii排序
function ASCII($params = array()){
    if(!empty($params)){
       $p =  ksort($params);
       if($p){
           $str = '';
           foreach ($params as $k=>$val){
               $str .= $k .'=' . $val . '&';
           }
           $strs = rtrim($str, '&');
           return $strs;
       }
    }
    return '参数错误';
}

// 获取经纬度-高德地图
function get_jwdgd(string $add){
    $url = "http://restapi.amap.com/v3/geocode/geo?key=83dc9baf2a6ac3569a0e2ced918eee93&address=".$add;
    $jsonjwd = get_request($url);
    $arrjwd = json_decode($jsonjwd, true);
    if ($arrjwd['geocodes'] == null) {
        $data['code'] = 0;
        $data['msg'] = "获取地址失败";
    }else{
        $data['code'] = 1;
        $data['msg'] = "获取成功";
        $data['jwds'] = $arrjwd['geocodes'][0];
        $data['jwd'] = explode(",", $data['jwds']['location']);
    }
    return $data;
}