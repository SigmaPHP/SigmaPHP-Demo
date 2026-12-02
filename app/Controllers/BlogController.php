<?php

namespace App\Controllers;

use SigmaPHP\Core\Controllers\BaseController;
use SigmaPHP\Core\Http\Request;
use SigmaPHP\Core\Http\Response;
use App\Models\Post;
use App\Models\Comment;

class BlogController extends BaseController
{
    /**
     * @var const int PER_PAGE
     */
    private const PER_PAGE = 5;

    /**
     * @var Post $postModel
     */
    private Post $postModel;

    /**
     * @var Comment $commentModel
     */
    private Comment $commentModel;
    
    /**
     * BlogController Constructor
     * 
     * @param Post $postModel
     * @param Comment $commentModel
     */
    public function __construct(Post $postModel, Comment $commentModel) {
        $this->postModel = $postModel;
        $this->commentModel = $commentModel;
    }

    /**
     * Homepage.
     * 
     * @param Request $request
     * @param int $page
     * @return Response
     */
    public function index(Request $request, $page = 1)
    {
        // if invalid page number, go home
        if (!is_numeric($page)) {
            return $this->route('home');
        }

        $posts = $this->postModel->all()->slice(
            ($page - 1) * (int) self::PER_PAGE,
            (int) self::PER_PAGE
        )->all();

        $pagesCount = ceil($this->postModel->count() / (int) self::PER_PAGE);
        $url = 'blog.index';

        return $this->render(
            'pages.blog.index', 
            compact('posts', 'page', 'pagesCount', 'url')
        );
    }

    /**
     * Search.
     * 
     * @param Request $request
     * @param string $keyword
     * @param int $page
     * @return Response
     */
    public function search(Request $request, $keyword, $page = 1)
    {
        $keyword = trim($keyword);

        // prevent XSS
        $keyword = htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');

        // if invalid search keyword or page number, just go home
        if (empty($keyword) || !is_numeric($page)) {
            return $this->route('home');
        }

        $result = $this->postModel->where('title', 'like', "%$keyword%")->all();

        $posts = $result->slice(
            ($page - 1) * (int) self::PER_PAGE,
            (int) self::PER_PAGE
        )->all();
        
        $pagesCount = ceil(count($result) / (int) self::PER_PAGE);
        $url = 'blog.index';
        
        return $this->render(
            'pages.blog.index', 
            compact('posts', 'page', 'pagesCount', 'keyword', 'url')
        );
    }

    /**
     * Show a single post.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function show(Request $request, $id)
    {        
        $post = $this->postModel->find($id);

        if (!$post->id) {
            return $this->error(404);
        }

        $comments = $this->commentModel
            ->where('post_id', '=', $post->id)
            ->all()->all();

        return $this->render(
            'pages.blog.show', 
            compact('post', 'comments')
        );
    }
}