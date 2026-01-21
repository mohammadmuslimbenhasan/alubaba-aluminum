<?php
namespace app\api\controller;

use app\model\Bishun as BishunModel;
use app\model\Cihai as CihaiModel;
use app\model\Chengyu as ChengyuModel;
use app\model\Xhzd as XhzdModel;
use app\model\Admin as AdminModel;
use app\model\Article as ArticleModel;
use app\model\Message as MessageModel;
use think\facade\Cookie;
use app\BaseController;
use think\facade\View;
use think\facade\Db;
use think\Request;
use QL\QueryList;
use think\facade\config;
// use think\facade\evn;

class Ceshi extends Base
{
	public function index(Request $request)
	{
		// return $this->api('data', 'msg', '4000');
		// $data = AdminModel::field('id,Adminname,create_time')->select();
		// $data = ArticleModel::paginate(4);
		$data = $request->post();
		halt($data);
		// if ($data->isEmpty()){
		// 	return $this->api($data, '数据不存在', 204);
		// }else{

		// }
		return $this->api($data, '数据请求成功', 200);

		dump('测试页面');
		$data = AdminModel::select()->toArray();
		dump($data);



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
	public function index2()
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
	public function index3()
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
