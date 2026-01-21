<?php
namespace app\admin\controller;

use app\model\Bishun as BishunModel;
use app\model\Chengyu as ChengyuModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use think\facade\Cookie;
use app\BaseController;
use think\facade\View;
use think\Request;

class Import extends Base
{
    public function index()
    {
    	return View::fetch();
    }
    // 导入成语1
    public function import(Request $request)
    {
    	halt('请先编辑导入内容');
        $str = '阿鼻地狱、阿党比周';
        // halt('请先编辑导入内容');
        // dump($_FILES);
        //获取表格的大小，限制上传表格的大小20M
        $file_size = $_FILES['myfile']['size'];
        if ($file_size > 20 * 1024 * 1024) {
            $this->error('文件大小不能超过20M');
            exit();
        }
        // dump($file_size);
        //限制上传表格类型
        $fileExtendName = substr(strrchr($_FILES['myfile']["name"], '.'), 1);
        //application/vnd.ms-excel  为xls文件类型
        if ($fileExtendName != 'xls') {
            $this->error('必须为excel表格，且必须为xls格式！');
            exit();
        }
        // dump($fileExtendName);
        if (is_uploaded_file($_FILES['myfile']['tmp_name'])) {
            // 有Xls和Xlsx格式两种
            $objReader = IOFactory::createReader('Xls');
            $filename = $_FILES['myfile']['tmp_name'];
            $objPHPExcel = $objReader->load($filename);  //$filename可以是上传的表格，或者是指定的表格
            $sheet = $objPHPExcel->getSheet(0);   //excel中的第一张sheet
            $highestRow = $sheet->getHighestRow();       // 取得总行数
            // $highestColumn = $sheet->getHighestColumn();   // 取得总列数
            //定义$usersExits，循环表格的时候，找出已存在的用户。
            $usersExits = [];
            //循环读取excel表格，整合成数组。如果是不指定key的二维，就用$data[i][j]表示。
            for ($j = 2; $j <= $highestRow; $j++) {
                $data = [];
                $data = [
                    'word' => $objPHPExcel->getActiveSheet()->getCell("B" . $j)->getValue(),
                    'pinyin' => $objPHPExcel->getActiveSheet()->getCell("C" . $j)->getValue(),
                    'explanation' => $objPHPExcel->getActiveSheet()->getCell("D" . $j)->getValue(),
                    'derivation' => $objPHPExcel->getActiveSheet()->getCell("E" . $j)->getValue(),
                    'example' => $objPHPExcel->getActiveSheet()->getCell("F" . $j)->getValue(),
                    'abbreviation' => $objPHPExcel->getActiveSheet()->getCell("G" . $j)->getValue(),
                ];
                if(strpos($str,$data['word']) !== false){ 
                 echo '已包含';
                }else{
                 echo '不包含'; 
                 ChengyuModel::create($data);
                }
            }
            // $this->success('导入成功！', '/' . config('app.path') . '/import', '', 1);
        }
    }
    // Excel文件导入-汉字unicode编码导入
    public function importunicode(Request $request)
    {
    	halt('请先编辑导入内容');
        // dump($_FILES);
        //获取表格的大小，限制上传表格的大小5M
        $file_size = $_FILES['myfile']['size'];
        if ($file_size > 5 * 1024 * 1024) {
            $this->error('文件大小不能超过5M');
            exit();
        }
        // dump($file_size);
        //限制上传表格类型
        $fileExtendName = substr(strrchr($_FILES['myfile']["name"], '.'), 1);
        //application/vnd.ms-excel  为xls文件类型
        if ($fileExtendName != 'xls') {
            $this->error('必须为excel表格，且必须为xls格式！');
            exit();
        }
        // dump($fileExtendName);
        if (is_uploaded_file($_FILES['myfile']['tmp_name'])) {
            // 有Xls和Xlsx格式两种
            $objReader = IOFactory::createReader('Xls');
            $filename = $_FILES['myfile']['tmp_name'];
            $objPHPExcel = $objReader->load($filename);  //$filename可以是上传的表格，或者是指定的表格
            $sheet = $objPHPExcel->getSheet(0);   //excel中的第一张sheet
            $highestRow = $sheet->getHighestRow();       // 取得总行数
            // $highestColumn = $sheet->getHighestColumn();   // 取得总列数
            //定义$usersExits，循环表格的时候，找出已存在的用户。
            $usersExits = [];
            //循环读取excel表格，整合成数组。如果是不指定key的二维，就用$data[i][j]表示。
            for ($j = 2; $j <= $highestRow; $j++) {
                $data[$j - 2] = [
                    'hanzi' => $objPHPExcel->getActiveSheet()->getCell("B" . $j)->getValue(),
                    'code' => $objPHPExcel->getActiveSheet()->getCell("C" . $j)->getValue(),
                    'unicode' => $objPHPExcel->getActiveSheet()->getCell("D" . $j)->getValue(),
                    'gbk' => $objPHPExcel->getActiveSheet()->getCell("E" . $j)->getValue(),
                    'gbk10' => $objPHPExcel->getActiveSheet()->getCell("F" . $j)->getValue(),
                    'quweima' => $objPHPExcel->getActiveSheet()->getCell("G" . $j)->getValue(),
                ];
            }
            // halt($data);
            //插入数据库
            $res = BishunModel::insertAll($data);
            if ($res) {
                $this->success('导入成功！', '/' . config('app.path') . '/import', '', 1);
            }
        }
    }

}
