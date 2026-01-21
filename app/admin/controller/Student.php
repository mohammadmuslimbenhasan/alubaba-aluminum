<?php
namespace app\admin\controller;

use app\model\Student as StudentModel;
use app\model\Classes as ClassesModel;
use app\validate\StudentValidate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use app\BaseController;
use think\facade\View;
use think\Request;

class Student extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        // 获取分类
        $classes = ClassesModel::order('id', 'desc')->select();
        View::assign('classes', $classes);
        $keys = ['classes_id' => '', 'keywords' => '', 'list_rows' => '100'];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 分类检测
            if (isset($keys['classes_id']) and $keys['classes_id'] != null) {
                $where[] = ['classes_id', '=', $keys['classes_id']];
            }else{
                $keys['classes_id'] = '';
            }
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['name|card|phone1|phone2|dormnum|remarks', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            // 条数
            if (!isset($keys['list_rows'])) {
                $keys['list_rows'] = '100';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = StudentModel::where($where)->order('id', 'desc')->paginate(['list_rows' => $keys['list_rows'], 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = StudentModel::order('id', 'desc')->paginate(13);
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
        // 获取分类
        $classes = ClassesModel::order('id', 'desc')->select();
        View::assign('classes', $classes);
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
            $validate = new StudentValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = StudentModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/student']);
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
        // 获取分类
        $classes = ClassesModel::order('id', 'desc')->select();
        View::assign('classes', $classes);
        // 根据id查询
        $data = StudentModel::find($id);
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
            $validate = new StudentValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            $ret = StudentModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/student']);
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
            $ret = StudentModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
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
            $ret = StudentModel::where('id', $id)->update($input);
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
                // 检测数据是否存在
                $notnull = $objPHPExcel->getActiveSheet()->getCell("A" . $j)->getValue();
                if ($notnull != null) {
                    $classes_id = '';
                    $classes_id = getnum($objPHPExcel->getActiveSheet()->getCell("A" . $j)->getValue());
                    $data[$j - 2] = [
                        'classes_id' => $classes_id,
                        'fenshu' => $objPHPExcel->getActiveSheet()->getCell("B" . $j)->getValue(),
                        'type' => $objPHPExcel->getActiveSheet()->getCell("C" . $j)->getValue(),
                        'dormnum' => $objPHPExcel->getActiveSheet()->getCell("D" . $j)->getValue(),
                        'name' => $objPHPExcel->getActiveSheet()->getCell("E" . $j)->getValue(),
                        'card' => $objPHPExcel->getActiveSheet()->getCell("F" . $j)->getValue(),
                        'xuejinum' => $objPHPExcel->getActiveSheet()->getCell("G" . $j)->getValue(),
                        'sex' => $objPHPExcel->getActiveSheet()->getCell("H" . $j)->getValue(),
                        'schoolname' => $objPHPExcel->getActiveSheet()->getCell("I" . $j)->getValue(),
                        'zhuangtai' => $objPHPExcel->getActiveSheet()->getCell("J" . $j)->getValue(),
                        'parents1' => $objPHPExcel->getActiveSheet()->getCell("K" . $j)->getValue(),
                        'card1' => $objPHPExcel->getActiveSheet()->getCell("L" . $j)->getValue(),
                        'phone1' => $objPHPExcel->getActiveSheet()->getCell("M" . $j)->getValue(),
                        'parents1' => $objPHPExcel->getActiveSheet()->getCell("N" . $j)->getValue(),
                        'card1' => $objPHPExcel->getActiveSheet()->getCell("O" . $j)->getValue(),
                        'phone2' => $objPHPExcel->getActiveSheet()->getCell("P" . $j)->getValue(),
                        'luqu' => $objPHPExcel->getActiveSheet()->getCell("Q" . $j)->getValue(),
                        'remarks' => $objPHPExcel->getActiveSheet()->getCell("R" . $j)->getValue(),
                        'create_time' => time(),
                        'update_time' => time(),
                    ];
                }
            }
            // halt($data);
            //插入数据库
            $res = StudentModel::insertAll($data);
            if ($res) {
                $this->success('导入成功！', '/' . config('app.path') . '/student', '', 1);
            }
        }
    }


}
