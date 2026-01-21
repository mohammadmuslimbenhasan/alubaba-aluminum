<?php
namespace app\admin\controller;

use app\model\Links as LinksModel;
use app\model\Pic as PicModel;
use app\model\Message as MessageModel;
use app\model\Article as ArticleModel;
use app\model\Recposdata as RecposdataModel;
use app\model\Record as RecordModel;
use app\model\Notice as NoticeModel;
use app\model\News as NewsModel;
use app\model\Banner as BannerModel;
use app\BaseController;
use think\Request;

class Pub extends Base
{
	public function deleteall(Request $request)
	{
		if (request()->isAjax()) {
	        $input = $request->post();
	        if ($input['db'] == null) {
	        	return json(['code' => 0, 'msg' => '请填写DB字段名称！']);
	        }
	        if (!isset($input['layTableCheckbox'])) {
	        	return json(['code' => 0, 'msg' => '请选择要删除的数据！']);
	        }
	        // halt($input);
	        // 获取删除id
	        // $id = implode(',',$input['layTableCheckbox']);
	        // 友情链接批量删除
	        if ($input['db'] == 'links') {
	        	$ret = LinksModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 图片批量删除
	        if ($input['db'] == 'pic'){
	        	$ret = PicModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 留言批量删除
	        if ($input['db'] == 'message'){
	        	$ret = MessageModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 文章批量删除
	        if ($input['db'] == 'article'){
	        	$ret = ArticleModel::destroy($input['layTableCheckbox']);
	        	foreach ($input['layTableCheckbox'] as $key => $item){
	        		$rid = RecposdataModel::where('article_id', $item)->select();
	        		$rid->delete();
	        	}
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 推荐位批量删除
	        if ($input['db'] == 'recposdata'){
	        	$ret = RecposdataModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 日志批量删除
	        if ($input['db'] == 'record'){
	        	$ret = RecordModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 公告删除
	        if ($input['db'] == 'notice'){
	        	$ret = NoticeModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 新闻删除
	        if ($input['db'] == 'news'){
	        	$ret = NewsModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        // 轮播图删除
	        if ($input['db'] == 'banner'){
	        	$ret = BannerModel::destroy($input['layTableCheckbox']);
	        	return json(['code' => 1, 'msg' => '删除成功']);
	        }
	        return json(['code' => 0, 'msg' => '未找到db字段！']);
	    } else {
	    	return json(['code' => 0, 'msg' => '非法请求！！']);
	    }
	}
}
