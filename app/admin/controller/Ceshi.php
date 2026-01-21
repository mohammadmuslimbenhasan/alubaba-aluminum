<?php
namespace app\admin\controller;

use app\model\Bishun as BishunModel;
use app\model\Cihai as CihaiModel;
use app\model\Chengyu as ChengyuModel;
use app\model\Xhzd as XhzdModel;
use app\model\User as UserModel;
use app\model\Article as ArticleModel;
use app\model\Message as MessageModel;
use app\model\Arctype as ArctypeModel;
use app\model\ZeaiUser as ZeaiUserModel;
use think\facade\Cookie;
use app\BaseController;
use think\facade\View;
use think\facade\Db;
use think\Request;
use QL\QueryList;
use think\facade\config;
use think\facade\Cache;
// use think\facade\evn;
// use phpqrcode;
use dh2y\qrcode\QRcode;

use TCPDF;
use Mpdf\Mpdf;

class Ceshi extends Base
{
	public function index()
	{
		$data = ZeaiUserModel::limit(20)->select()->toArray();
		halt($data);
		dump('测试');
	}
	public function index20240904()
	{
		$arr[0] = array('title'=>'酸菜鱼','price'=>'100.4','num'=>'10');
	    $arr[1] = array('title'=>'可乐鸡翅+蒜蓉蒸扇贝','price'=>'10.3','num'=>'6');
	    $arr[2] = array('title'=>'紫苏焖鹅+梅菜肉饼+椒盐虾+北京烤鸭','price'=>'10.0','num'=>'8');

		$feie['USER'] = '842010953@qq.com'; //*必填*：飞鹅云后台注册账号
		$feie['UKEY'] = 'uGwxxDUcYuw3Sfcf'; //*必填*: 飞鹅云后台注册账号后生成的UKEY 【备注：这不是填打印机的KEY】
		$feie['SN'] = '922621535';          //*必填*：打印机编号，必须要在管理后台里添加打印机或调用API接口添加之后，才能调用API
		$feie['KEY'] = 'njdjpp55';          //*选填*：打印机KEY
		$feie['IP'] = 'api.feieyun.cn';     //接口路径
		$feie['PORT'] = '80';               //接口IP端口
		$feie['PATH'] = '/Api/Open/';       //接口路径
		
		//名称14 单价6 数量3 金额6-->这里的字节数可按自己需求自由改写，14+6+3+6再加上代码写的3个空格就是32了，58mm打印机一行总占32字节
		$content = $this->test($arr,14,6,3,6);
		$ret = printMsg($feie, $content);
		halt($ret);



	}
	public function test($arr,$A,$B,$C,$D)
	{
		$content = '<CB>艾尚校园优选</CB><BR>';
		$content .= '序号：<BOLD>#001</BOLD> <BR>';
		$content .= '订单编号：202408270001<BR>';
		$content .= '配送方式：同城配送(0元)<BR>';
		$content .= '<B>测试</B><BR>';
		$content .= '<B>13100000001</B><BR>';
		$content .= '<B>河北省邯郸市邯山区南环路科信学院广才楼502</B><BR>';
		$content .= '下单时间：2024-05-26 19：:21:57<BR>';
		$content .= '付款时间：2024-05-26 19：:22:04<BR>';
		$content .= '付款方式：微信支付<BR>';
		$content .= '--------------------------------<BR>';
		$content .= '商品名称　　　  单价  数量 金额<BR>';
		$content .= '--------------------------------<BR>';
		$total = 0;
		foreach ($arr as $k5 => $v5) {
			$total =  $total + $v5['price'] * $v5['num'];
	        $name = $v5['title'];
	        $price = $v5['price'];
	        $num = $v5['num'];
	        $prices = $v5['price']*$v5['num'];
	        $kw3 = '';
	        $kw1 = '';
	        $kw2 = '';
	        $kw4 = '';
	        $str = $name;
	        $blankNum = $A;//名称控制为14个字节
	        $lan = mb_strlen($str,'utf-8');
	        $m = 0;
	        $j=1;
	        $blankNum++;
	        $result = array();
	        if(strlen($price) < $B){
	              $k1 = $B - strlen($price);
	              for($q=0;$q<$k1;$q++){
	                    $kw1 .= ' ';
	              }
	              $price = $price.$kw1;
	        }
	        if(strlen($num) < $C){
	              $k2 = $C - strlen($num);
	              for($q=0;$q<$k2;$q++){
	                    $kw2 .= ' ';
	              }
	              $num = $num.$kw2;
	        }
	        if(strlen($prices) < $D){
	              $k3 = $D - strlen($prices);
	              for($q=0;$q<$k3;$q++){
	                    $kw4 .= ' ';
	              }
	              $prices = $prices.$kw4;
	        }
	        for ($i=0;$i<$lan;$i++){
	          $new = mb_substr($str,$m,$j,'utf-8');
	          $j++;
	          if(mb_strwidth($new,'utf-8')<$blankNum) {
	            if($m+$j>$lan) {
	              $m = $m+$j;
	              $tail = $new;
	              $lenght = iconv("UTF-8", "GBK//IGNORE", $new);
	              $k = $A - strlen($lenght);
	              for($q=0;$q<$k;$q++){
	                $kw3 .= ' ';
	              }
	              if($m==$j){
	                $tail .= $kw3.' '.$price.' '.$num.' '.$prices;
	              }else{
	                $tail .= $kw3.'<BR>';
	              }
	              break;
	            }else{
	              $next_new = mb_substr($str,$m,$j,'utf-8');
	              if(mb_strwidth($next_new,'utf-8')<$blankNum) continue;
	              else{
	                $m = $i+1;
	                $result[] = $new;
	                $j=1;
	              }
	            }
	          }
	        }
	        $head = '';
	        foreach ($result as $key=>$value) {
	          if($key < 1){
	            $v_lenght = iconv("UTF-8", "GBK//IGNORE", $value);
	            $v_lenght = strlen($v_lenght);
	            if($v_lenght == 13) $value = $value." ";
	            $head .= $value.' '.$price.' '.$num.' '.$prices;
	          }else{
	            $head .= $value.'<BR>';
	          } 
	        }
	        $content .= $head.$tail;
	        @$nums += $prices;
	    }
		$content .= '--------------------------------<BR>';
		$content .= '备注：无<BR>';
		$content .= '合计：<BOLD>5元</BOLD><BR>';
		$content .= '<BR>';
		$content .= '<BR>';
		return $content;
	}
	public function index2024082701()
	{
		// 获取输入的文字
		$text = "测试文字测试文字测试文字测试文字";

		// 获取选择的字体
		$font = 'msyh';

		// 设置生成图片的宽度和高度
		$width = 400;
		$height = 200;

		// 创建一个空白图片
		$image = imagecreatetruecolor($width, $height);

		// 设置背景颜色和文字颜色
		$backgroundColor = imagecolorallocate($image, 255, 255, 255);
		$textColor = imagecolorallocate($image, 0, 0, $backgroundColor);

		// 使用选择的字体
		$fontFile = $_SERVER['DOCUMENT_ROOT'] .'/font/' . $font . '.ttf';
		// halt($fontFile);

		// 绘制文字到图片上
		// $image表示要添加文字的图像资源，$size表示字体大小，$angle表示字体倾斜角度，$x和$y表示文字起始坐标，
		// $color表示字体颜色，$fontfile表示字体文件的路径，$text表示要添加的文字
		imagettftext($image, 20, 0, 10, 100, $textColor, $fontFile, $text);

		// 保存生成的图片
		$filename = '/imagessave/' . time() . '.jpg';
		// imagepng($image, $filename);
		imagejpeg($image, $_SERVER['DOCUMENT_ROOT'] . $filename);

		// 关闭图片资源
		imagedestroy($image);

		// 将生成的文字信息保存到数据库
		// $result = Db::name('text')->insert([
		//   'text' => $text,
		//   'font' => $font,
		//   'image' => $filename
		// ]);

	}
	public function index_mpdf()
	{
		// 获取栏目
        $data= ArctypeModel::select()->toArray();
        header("Content-type: text/html; charset=utf-8");
        $mpdf = new Mpdf();
        //自动识别文字字符
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;
        //要生成的html文件
        $html = '<table style="border-collapse: collapse; width: 900px; height: 56px; font-family: 宋体; font-size: 20px; position: relative;">
        <tbody>
            <tr style="height:75px;text-align:center" class="firstRow">
                <td style="font-weight: bold;font-size:34px;text-align:center" colspan="3">
                    网站管理类系统栏目表
                </td>
            </tr>
            <tr style="height:75px;">
                <td colspan="3">
                     
                </td>
            </tr>';
            
            $html .='<tr style="height:32px">
                <td style="font-weight: normal;"></td>
                <td style="font-weight: normal;"></td>
                <td style="font-weight: normal;"></td>
            </tr>
            <tr style="height:75px;">
                <td colspan="3">
                     
                </td>
            </tr>
            <tr style="height:32px;text-align:left">
                <td style="    font-weight: normal;" colspan="3">
                    
                </td>
            </tr>
            <tr style="height:32px;text-align:center;font-size:16px">
                <td style="border: 1px solid #ccc;font-weight: normal; width: 20%;text-align:center;font-size:18px;height:45px;">
                    栏目ID
                </td>
                <td style="border: 1px solid #ccc;font-weight: normal; width: 20%;text-align:center;font-size:18px;">
                    栏目名称
                </td>
                <td style="border: 1px solid #ccc;font-weight: normal; width: 10%;text-align:center;font-size:18px;">
                    模版名称
                </td>
            </tr>';
            // halt($goods);
            if (count($data) > 0) {
               foreach ($data as $key=>$value){
                   // 内容转换
                   // if ($value['IoT'] == 1){
                   //     $value['IoT'] = "是";
                   // }else{
                   //     $value['IoT'] = "否";
                   // }

                   $html .='<tr style="height:35px;text-align:center;font-size:16px;text-align:center">
                       <td style="border: 1px solid #ccc;font-weight: normal;text-align:center;font-size:16px;height:45px;">';
                   $html .= $value['id'];        
                   $html .='    </td>
                       <td style="border: 1px solid #ccc;font-weight: normal;text-align:center;font-size:16px;">';
                   $html .= $value['title'];
                   $html .='</td>
                       <td style="border: 1px solid #ccc;font-weight: normal;text-align:center;font-size:16px;">';
                   $html .= $value['temparctype']; 
                   $html .='</td>
                   </tr>';
               } 
            }   
            
			$html .='<tr style="height:75px;">
			    <td style="height:45px;">
			         管理员：
			    </td>
			</tr>
            
        </tbody>
        </table>';
        // dump($html);die();
        //对html文件进行转换成pdf的格式
        $mpdf->WriteHTML($html);
        // dump($mpdf);die();
        $pdfurl = 'pdf/' . time() . rand(000,999) . '测试.pdf';
        $mpdf->Output($pdfurl, "F"); // "D" 下载  "I"在线浏览 "F" 保存文件到
        halt($pdfurl);
        //记得使用exit,防止乱码
        exit();
    }
	public function index20240812()
	{
		$code = new QRcode();
	    $res = $code->png('666',false, 6)->entry();
	    dump($res);

	}
	public function index8()
	{
		// dump('redis缓存');
		// // 写入缓存
		// $config['time']   = '2022-04-16';
		// $config['title']  = '测试redis';
		// $config['mark']  = '第一次使用Redis';
		// Cache::store('redis')->set('config', $config);
		// // 读取缓存
		// $config = Cache::store('redis')->get('config');
		// dump($config);
		// die;
		
	}
public function index7()
{		
	// PDF生成 P竖排 L横排
	$pdf = new Tcpdf('P', 'mm', 'A4', true, 'UTF-8', false);
    // 设置打印模式,设置文档信息
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Nicola Asuni');
    $pdf->SetTitle('TCpdf文档'); //浏览器浏览时标题
    $pdf->SetSubject('TCPDF Tutorial');
    $pdf->SetKeywords('TCPDF, PDF, PHP, example, test, guide');
    // 是否显示页眉和是否显示页脚
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    // 设置页眉和页脚信息内容
    $pdf->SetHeaderData('/images/qq.png', 10, '001', '', array(0,64,255), array(0,64,128));
    $pdf->setFooterData(array(0,64,0), array(0,64,128));
    // 设置页眉和页脚字体
    $pdf->setHeaderFont(Array('dejavusans', '', '10'));
    $pdf->setFooterFont(Array('dejavusans', '', '10'));
    // 设置间距
    $pdf->SetHeaderMargin('3');
    $pdf->SetFooterMargin('10');
    // 设置左、上、右的间距
    $pdf->SetMargins('10', '10', '10');
    // 设置是否自动分页  距离底部多少距离时分页
    $pdf->SetAutoPageBreak(TRUE, '15');
    // 设置默认等宽字体
    $pdf->SetDefaultMonospacedFont('courier');
    // 设置行高
    $pdf->setCellHeightRatio(1);
    // 设置图像比例因子
    $pdf->setImageScale(1.25);
    //设置默认字体子集模式
    $pdf->setFontSubsetting(true);
    // 设置字体为中文
    $pdf->SetFont('stsongstdlight', '', 12, '', true);
    $n = 1;
    
    for($i = 0; $i < $n; $i ++){
        $content = '<!doctype html>';
        $content .= '<html lang="en">';
        $content .= '<head>';
        $content .= '<meta charset="UTF-8" />';
        $content .= '<title>开标说明</title>';
        $content .= '</head>';
        $content .= '<body>';
		$content .= '<div style="width: 1080px; height: 1528px; margin: 0 auto; padding: 30px 10px 10px;line-height:15px;">';
		$content .= '<p style="font-size:28px;line-height: 1px;text-align: center;">河北省邯郸市第一医院检查报告单</p>';
		$content .= '<p style="font-size:15px; line-height: 1px;text-align: center;">HEBEI HANDAN FIRST HOSPITAL Medical Test Report</p>';
		$content .= '<p style="font-size:15px; line-height:1px">门诊：  <span class="blod">普通</span> </p>';
		$content .= '<p style="font-size:15px; line-height:1px">检测项目：新型冠状病毒核酸检测</p>';
		$content .= '<p style="font-size:15px; line-height:1px">ITEMS：2019-nCov RNA Testing</p>';
		$content .= '<div class="line" style="border-top: 2px solid #000;height:3px;line-height: 3px;"></div>';
		$content .= '<table border = "none" cellspacing = "2" cellpadding = "1" width = "100%" style = "table-layout:fixed;word-wrap:break-word;" >';
		$content .= '<tr>';
		$content .= '<td>姓名/Name：</td>';
		$content .= '<td>患者编号/Patient ID:</td>';
		$content .= '<td>科室/Division：</td>';
		$content .= '<td>标本种类/Sample Type：</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td>解**召</td>';
		$content .= '<td>8888888888</td>';
		$content .= '<td>A核酸检测</td>';
		$content .= '<td>咽拭子</td>';
		$content .= '</tr>';
		$content .= '<tr><td></td></tr>';
		$content .= '<tr>';
		$content .= '<td>性别/Gender：</td>';
		$content .= '<td>条码/Barcode:</td>';
		$content .= '<td>身份证/Card：</td>';
		$content .= '<td></td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td>男/Male</td>';
		$content .= '<td>90010316250</td>';
		$content .= '<td>130528****0406****</td>';
		$content .= '<td></td>';
		$content .= '</tr>';
		$content .= '</table>';
		$content .= '<div class="line" style="border-bottom: 2px solid #000;height:3px;line-height: 3px;"></div>';
		$content .= '<div style="width:100%;height:0px;line-height:-5px"></div>';
		$content .= '<table border = "none" cellspacing = "2" cellpadding = "1" width = "100%" style = "table-layout:fixed;word-wrap:break-word;" >';
		$content .= '<tr>';
		$content .= '<td colspan="2">项目名称(TEST&nbsp;ITEM)</td>';
		$content .= '<td>结果(RESULT)</td>';
		$content .= '<td colspan="2">参考区间(REFERENCE&nbsp;INTERVAL)</td>';
		$content .= '</tr>';
		$content .= '<div class="line" style="border-top: 2px solid #000;height:3px;line-height: 3px;"></div>';
		$content .= '<tr>';
		$content .= '<td colspan="2">新型冠状病毒核酸检测</td>';
		$content .= '<td>阴性</td>';
		$content .= '<td colspan="2">阴性</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td colspan="2">2019- -nCoV RNA</td>';
		$content .= '<td>Negative</td>';
		$content .= '<td colspan="2">Negative</td>';
		$content .= '</tr>';
		$content .= '</table>';
		$content .= '<div style="width:100%;line-height: 200px"> </div>';
		$content .= '<p style="font-size:15px; line-height: 3px;text-align: center;">方法学:实时荧光定量PCR。检出限: 500copies/mL.</p>';
		$content .= '<p style="font-size:15px; line-height: 3px;text-align: center;">检测结果仅适用于此次采集样本，单次核酸检测阴性不能完全排除新型冠状病毒感染。</p>';
		$content .= '<p style="font-size:15px; line-height: 3px;text-align: center;">Methodology: Real-time PCR.Detection Limit: 500 copies/mL.This result is only valid for the tested sample.</p>';
		$content .= '<p style="font-size:15px; line-height: 3px;text-align: center;">A single negative nucleic acid test cannot completely rule out a novel Coronavirus infection.';
		$content .= '</p>';
		$content .= '<div class="line" style="border-top: 2px solid #000;height:3px;line-height: 3px;"></div>';
		$content .= '<table border = "none" cellspacing = "3" cellpadding = "1" width = "100%" style = "table-layout:fixed;word-wrap:break-word;" >';
		$content .= '<tr>';
		$content .= '<td width="125">送检医师/Physican:</td>';
		$content .= '<td>核酸检测a</td>';
		$content .= '<td>检验者/Verifier:</td>';
		$content .= '<td>曹文辉</td>';
		$content .= '<td width="110">审核者/Reviewer:</td>';
		$content .= '<td>吕长英</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td colspan="3">采集时间/Collection time: 2021-08 -24 16:31:55</td>';
		$content .= '<td colspan="3">接收时间/Receiving time: 2021-08 -24 16:31:55</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td colspan="3">检测时间/Detection time:2021 -08-2416:31:55</td>';
		$content .= '<td colspan="3">报告时间/Report time: 2021-08 -24 19:34: 10</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td colspan="6">地址:邯郸市丛台区丛台路25号电话: 0310 8635598</td>';
		$content .= '</tr>';
		$content .= '<tr>';
		$content .= '<td colspan="6">Add: NO. 25, CongTai Road, CongTai Distrecit, Handan City, Hebei Province Tel: 0310-8635598</td>';
		$content .= '</tr>';
		$content .= '</table>';
		$content .= '</div>';
        // 添加页面
        $pdf->AddPage();
        // $pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', $autopadding=true); 
        $pdf->writeHTMLCell(0, 0, '', '', $content, 0, 1, 0, true, '', true);
    }
    $pdf->lastPage();
	//PDF输出   I：在浏览器中打开，D：下载，F：在服务器生成pdf ，S：只返回pdf的字符串
	ob_clean(); //保存到服务器时需要添加这一行
	// 组合pdf名称-注意目录文件夹 必须存在
	$pdfurl = '/pdf/' . time() . rand(000,999) . '测试.pdf';
    $res = $pdf->Output($_SERVER['DOCUMENT_ROOT'] . $pdfurl, 'F');
    dump($pdfurl);
    exit();
}
	public function pdf($html){
	 
	        vendor('Tcpdf.tcpdf');
	        $pdf = new \Tcpdf('P', 'mm', 'A4', true, 'UTF-8', false);
	        // 设置打印模式,设置文档信息
	        $pdf->SetCreator(PDF_CREATOR);
	        $pdf->SetAuthor('Nicola Asuni');
	        $pdf->SetTitle('开标说明');
	        $pdf->SetSubject('TCPDF Tutorial');
	        $pdf->SetKeywords('TCPDF, PDF, PHP, example, test, guide');
	        // 是否显示页眉和是否显示页脚
	        $pdf->setPrintHeader(false);
	        $pdf->setPrintFooter(true);
	        // 设置页眉和页脚信息内容
	        $pdf->SetHeaderData('logo.jpg', 40, 'Helloweba.com', '开标说明', array(0,64,255), array(0,64,128));
	        $pdf->setFooterData(array(0,64,0), array(0,64,128));
	        // 设置页眉和页脚字体
	        $pdf->setHeaderFont(Array('dejavusans', '', '12'));
	        $pdf->setFooterFont(Array('dejavusans', '', '10'));
	        // 设置间距
	        $pdf->SetHeaderMargin('5');
	        $pdf->SetFooterMargin('10');
	        // 设置左、上、右的间距
	        $pdf->SetMargins('10', '10', '10');
	        // 设置是否自动分页  距离底部多少距离时分页
	        $pdf->SetAutoPageBreak(TRUE, '15');
	        // 设置默认等宽字体
	        $pdf->SetDefaultMonospacedFont('courier');
	        // 设置行高
	        $pdf->setCellHeightRatio(1);
	        // 设置图像比例因子
	        $pdf->setImageScale(1.25);
	        //设置默认字体子集模式
	        $pdf->setFontSubsetting(true);
	        // 设置字体
	        $pdf->SetFont('stsongstdlight', '', 14, '', true);
	        $pdf->AddPage();
	        $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
	//PDF输出   I：在浏览器中打开，D：下载，F：在服务器生成pdf ，S：只返回pdf的字符串
	        $pdf->Output('开标说明'.'.pdf', 'I');
	    }
	public function index5()
	{
		dump('redis缓存');
		// 写入缓存
		$config['time']   = '2022-04-16';
		$config['title']  = '测试redis';
		$config['mark']  = '第一次使用Redis';
		Cache::store('redis')->set('config', $config);
		// 读取缓存
		$config = Cache::store('redis')->get('config');
		dump($config);
		die;
	}
	public function index4()
	{
		return $this->jump('测试跳转','/', 1);
		// dump('测试页面');
		// $r = XhzdModel::where('hanzi','份')->find();
		// halt($r);
		// halt(1);
		die;
		$data = BishunModel::where('hanzi', '解')->order('id', 'asc')->select()->toArray();
		halt($data);
		foreach ($data as $key => $item){
			$has = XhzdModel::where('hanzi', $item['hanzi'])->find();
			if($has){
				$rt = [];
				$rt['py'] = $has['py'];
				$rt['pinyin'] = $has['pinyin'];
				$rt['body'] = $has['body'];
				$rt['other'] = $has['other'];
				$rt['isok'] = 1;
				BishunModel::where('id', $item['id'])->update($rt);
			}else{
				$rt = [];
				$rt['py'] = "";
				$rt['pinyin'] = "";
				$rt['body'] = "";
				$rt['other'] = "";
				$rt['isok'] = 2;
				BishunModel::where('id', $item['id'])->update($rt);
			}
		}
		dump('操作完成');
		dump(tm());
		// $data = ChengyuModel::where('abbreviation', null)->select()->toArray();
		// foreach ($data as $key => $item){
		// 	$rt = "";
		// 	$arr = explode('  ', $item['pinyin']);
		// 	foreach ($arr as $k => $v){
		// 		$rt = $rt.substr($v,0,1);
		// 	}
		// 	$in['abbreviation'] = $rt;
		// 	ChengyuModel::where('id', $item['id'])->update($in);
		// }
		
		// dump('操作完成');
	}
	// 数据数据格式调整
	public function index3()
	{
		// halt(2);
		$data = BishunModel::where('isok', 2)->order('id', 'asc')->field('id,bswbsbm')->limit(5000)->select()->toArray();
		// halt($data);
		foreach ($data as $key => $item){
			if(strpos($item['bswbsbm'],'U+') !== false){ 
			// echo '已包含';
				$rt['bswbsbm'] = "";
				$rt['isok'] = 1;
				BishunModel::where('id', $item['id'])->update($rt);
			}else{
				$rt['bswbsbm'] = $item['bswbsbm'];
				$rt['isok'] = 1;
				BishunModel::where('id', $item['id'])->update($rt);
			}
		}
		dump('完成');
		// halt($data);
	}
	public function index2()
	{
		$data = BishunModel::where('bspngok', 0)->order('id', 'asc')->field('id,code,gif')->limit(2000)->select()->toArray();
		foreach ($data as $key => $item){
			if(strpos($item['gif'], 'http://bs.kaishicha.com/zitu.asp?zicode=') !== false){
				// 匹配成功
				$dd['gif'] = str_replace('http://bs.kaishicha.com/zitu.asp?zicode=','/bishun/gif/',$item['gif']).'.gif';
				$dd['bspngok'] = 1;
				BishunModel::where('id', $item['id'])->update($dd);
			}else{
				// 匹配不成功
				$dd['gif'] = $item['gif'];
				$dd['bspngok'] = 1;
				BishunModel::where('id', $item['id'])->update($dd);
			}
		}
		dump('操作完成');

	}
	public function index1(){
		// header("Content-type: text/html; charset=utf-8");
		// header("Content-type: text/html; charset=gb2312");
		// 定义网址
		$burl = "http://bs.kaishicha.com/";
		$url = $burl."4e02.html";
		// 获取页面
		$ql = QueryList::get($url);
		$rt = [];
		// 获取笔顺
		$bishun = iconv('GBK','UTF-8',$ql->find('.bishun')->html());
		$rt['bishun'] = cut('顺序：</b></span>','<p>',$bishun);
		// 获取笔顺编码
		$bishunbm = $ql->find('.zhongnr2>p>span:eq(0)>b')->text();
		$rt['bishunbm'] = trim(strrchr($bishunbm, '：'),'：');
		// 获取swf
		$swf = $ql->find('.bishundh embed')->attr('src');
		if ($swf != null){
			$rt['swf'] = $burl.$swf;
		}else{$rt['swf'] = '';}
		// 获取笔顺动图
		$gif = $ql->find('.bishundh>img')->attr('src');
		if ($gif != null){
			$rt['gif'] = $burl.$gif;
		}else{$rt['gif'] = '';}
		// 获取笔顺分步演示图
		$bspng = $ql->find('.bsfbt>img')->attr('src');
		$rt['bspng'] = $burl . $bspng;
		// 获取部首
		$htmls = preg_replace("'([\r\n])[\s]+'", "", iconv('GBK','UTF-8',$ql->getHtml()));
		$html = strstr($htmls,"部首:");
		$rt['bushou'] = cut('部首: ','<br>', $html);
		$rt['bwbh'] = cut('部外笔画: ','<br>总笔画', $html);
		$rt['bihua'] = cut('总笔画: ','<p>', $html);
		// 延时1秒
		sleep(1);
		// 输出打印
		dump($rt);
		dump($ql);die;
	}
    // 清除缓存
	public function clear()
	{
		$file_index = root_path() . "runtime\index";
		if(del_dir(runtime_path()) && del_dir($file_index)){
		 	return json(['code' => 1, 'msg' => '清除缓存成功!']);
		}else{
		    return json(['code' => 0, 'msg' => '清除缓存失败!']);
		}
	}
}
