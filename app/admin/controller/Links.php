<?php
namespace app\admin\controller;

use app\model\Links as LinksModel;
use app\validate\LinksValidate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\BaseController;
use think\facade\View;
use think\Request;

class Links extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        $keys = ['keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get(['keywords']);
        if ($keys != null) {
            $where = [];
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['id|title|linkurl', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = LinksModel::where($where)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = LinksModel::order('id', 'desc')->paginate(13);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create()
    {
        $sorts = LinksModel::order('sort', 'desc')->find();
        $sort = $sorts['sort'] + 1;
        View::assign('sort', $sort);
        return View::fetch();
    }
    /**
     * 保存新建的资源
     *
     * @param  \think\Request  $request
     * @return \think\Response
     */
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new LinksValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = LinksModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/links']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 显示指定的资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function read($id)
    {
        //
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 根据id查询
        $data = LinksModel::find($id);
        // 读取栏目
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 保存更新的资源
     *
     * @param  \think\Request  $request
     * @param  int  $id
     * @return \think\Response
     */
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new LinksValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            unset($input['_method']);
            $ret = LinksModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/links']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 删除指定资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = LinksModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax排序
    public function sort(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = LinksModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax+layui修改状态
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = LinksModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // Excel文件导入
    public function import(Request $request)
    {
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
                    'title' => $objPHPExcel->getActiveSheet()->getCell("A" . $j)->getValue(),
                    'linkurl' => $objPHPExcel->getActiveSheet()->getCell("B" . $j)->getValue(),
                    'sort' => $objPHPExcel->getActiveSheet()->getCell("C" . $j)->getValue(),
                    'create_time' => time(),
                ];
                // 看下用户名是否存在。将存在的用户名保存在数组里。
                // $userExist = db('admin')->where('admin_username', $data[$j - 2]['admin_username'])->find();
                // if ($userExist) {
                //     array_push($usersExits, $data[$j - 2]['admin_username']);
                // }
            }
            //halt($usersExits);
            // dump($usersExits);
            // dump($data);die;
            //如果有已存在的用户名，就不插入数据库了。
            // if ($usersExits != []) {
            //     //把数组变成字符串，向前端输出。
            //     $c = implode(" / ", $usersExits);
            //     $this->error('Excel中以下用户名已存在:' . $c, "/backend/admin/create", '', 20);
            //     exit();
            // }
            //halt($data);
            //插入数据库
            $res = LinksModel::insertAll($data);
            if ($res) {
                $this->success('导入成功！', '/' . config('app.path') . '/links', '', 1);
            }
        }
    }
    public function excel()
    {
        //数据库查询
        $data = LinksModel::select();
        // 数据导出
        $info = $data;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        //设置第一行小标题
        $k = 1;
        $sheet->setCellValue('A'.$k, 'ID');
        $sheet->setCellValue('B'.$k, '链接名称');
        $sheet->setCellValue('C'.$k, '链接地址');
        $sheet->setCellValue('D'.$k, '状态');
        $sheet->setCellValue('E'.$k, '排序');
        $sheet->setCellValue('F'.$k, '时间');
        //设置A单元格的宽度 同理设置每个
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(25);
        // 获取url
        // $url = SysconModel::where('field', 'basehost')->value('value');
        //循环赋值
        foreach ($info as $key => $value) {
            // 组合数据
            if($value['status'] == 1){
                $status = '显示';
            }else{
                $status = '隐藏';
            }
            // 时间修改
            $create_time = strtotime($value['create_time']);
            // 写入数据
            $k++;
            $sheet->setCellValue('A'.$k, $value['id']);
            $sheet->setCellValue('B'.$k, $value['title']);
            $sheet->setCellValue('C'.$k, $value['linkurl']);
            $sheet->setCellValue('D'.$k, $status);
            $sheet->setCellValue('E'.$k, $value['sort']);
            $sheet->setCellValue('F'.$k, date("Y-m-d",strtotime($value['create_time'])));
            
        }
        // 总行数获取
        $row = $k;
        //设置sheet的名字
        $spreadsheet->getActiveSheet()->setTitle('from');
        // 获取数据所有位置+第一行等常用设置
        $cols = 'F'; // 总列数 - 需要手动修改
        $rows = "A1:" . $cols . $row; // 总占位
        $rows1 = "A1:" . $cols . '1';
        //水平居中 + 边框
        $styleArray = [
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN //细边框
                ]   
            ]
        ]; 
        $sheet->getStyle($rows)->applyFromArray($styleArray);
        // 垂直居中
        $spreadsheet->getActiveSheet()->getStyle($rows)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
        // 设置默认行高
        $spreadsheet->getActiveSheet()->getDefaultRowDimension()->setRowHeight(23);
        //设置行高
        for ($i=2; $i <= $row; $i++){
            $spreadsheet->getActiveSheet()->getRowDimension("$i")->setRowHeight(23);
        }
        // 设置字体大小
        $sheet->getStyle($rows)->getFont()->setSize(13);
        // 设置第一行加粗
        $spreadsheet->getActiveSheet()->getStyle($rows1)->getFont()->setBold(true);
        // 设置第一行颜色
        $spreadsheet->getActiveSheet()->getStyle($rows1)
            ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
        // 设置第一行标题行高
        $spreadsheet->getActiveSheet()->getRowDimension('1')->setRowHeight(35);
        // 文件名称
        $file_name = '数据导出-'.date('Y-m-d-H-i-s', time()) . rand(1000, 9999);
        //第一种保存方式
        /*$writer = new Xlsx($spreadsheet);
        //保存的路径可自行设置
        $file_name = '../'.$file_name . ".xlsx";
        $writer->save($file_name);*/
        //第二种直接页面上显示下载
        // $file_name = $file_name . ".xlsx";
        $file_name = $file_name . ".csv";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$file_name.'"');
        header('Cache-Control: max-age=0');
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        //注意createWriter($spreadsheet, 'Xls') 第二个参数首字母必须大写
        $writer->save('php://output');
    }
}
