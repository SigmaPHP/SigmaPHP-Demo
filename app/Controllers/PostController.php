<?php

namespace App\Controllers;

use SigmaPHP\Core\Controllers\BaseController;
use SigmaPHP\Core\Http\Request;
use SigmaPHP\Core\Http\Response;
use App\Models\Post;

class PostController extends BaseController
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
     * PostController Constructor
     * 
     * @param Post $postModel
     */
    public function __construct(Post $postModel) {
        $this->postModel = $postModel;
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
        $result = $this->postModel->where('user_id', '=', 
            $this->cookie()->get('user_id'))->all();

        $posts = $result->slice(
            ($page - 1) * (int) self::PER_PAGE,
            (int) self::PER_PAGE
        )->all();

        $pagesCount = ceil(count($result) / (int) self::PER_PAGE);
        $url = 'posts.index';

        return $this->render(
            'pages.posts.index', 
            compact('posts', 'page', 'pagesCount', 'url')
        );
    }

    /**
     * Create a new post.
     *
     * @param Request $request
     * @return Response
     */
    public function create(Request $request)
    {
        $action = 'Create';
        $title = '';
        $summary = '';
        $body = '';

        return $this->render('pages.posts.form', compact(
            'action',
            'title',
            'summary',
            'body'
        ));
    }

    /**
     * Submit Create Post.
     * 
     * @return Response
     */
    public function submitCreate(Request $request)
    {
        $title = trim((string) $request->post('title'));
        $summary = trim((string) $request->post('summary'));
        $body = trim((string) $request->post('body'));

        $error = '';

        if (empty($title)) {
            $error = 'Title is required.';
        }
        elseif (strlen($title) < 25) {
            $error = 'Title must be at least 25 characters.';
        }
        elseif (empty($summary)) {
            $error = 'Summary is required.';
        }
        elseif (strlen($summary) < 50) {
            $error = 'Summary must be at least 50 characters.';
        }
        elseif (empty($body)) {
            $error = 'Body is required.';
        }
        elseif (strlen(strip_tags($body)) < 100) {
            $error = 'Body must be at least 100 characters';
        }

        if (!empty($error)) {
            $this->flash('error', $error);
            $this->saveOldValues();
            
            return $this->back();
        }

        $post = new Post();

        $post->title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $post->summary = htmlspecialchars($summary, ENT_QUOTES, 'UTF-8');
        $post->body = $body;
        $post->user_id = $this->cookie()->get('user_id');
        $post->comments_count = 0;
        $post->author_name = $this->cookie()->get('first_name') . ' ' . 
            $this->cookie()->get('last_name');
        
        $post->save();

        $this->flash('success', 'Your post was created successfully');
        return $this->route('posts.index');
    }

    /**
     * Update a post.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            return $this->error(404);
        }

        $id = $post->id;
        $action = 'Edit';
        $title = $post->title;
        $summary = $post->summary;
        $body = $post->body;

        return $this->render('pages.posts.form', compact(
            'id',
            'action',
            'title',
            'summary',
            'body'
        ));
    }

    /**
     * Submit Update Post.
     * 
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function submitUpdate(Request $request, $id)
    {
        $title = trim((string) $request->post('title'));
        $summary = trim((string) $request->post('summary'));
        $body = trim((string) $request->post('body'));

        $error = '';

        if (empty($title)) {
            $error = 'Title is required.';
        }
        elseif (strlen($title) < 25) {
            $error = 'Title must be at least 25 characters.';
        }
        elseif (empty($summary)) {
            $error = 'Summary is required.';
        }
        elseif (strlen($summary) < 50) {
            $error = 'Summary must be at least 50 characters.';
        }
        elseif (empty($body)) {
            $error = 'Body is required.';
        }
        elseif (strlen(strip_tags($body)) < 100) {
            $error = 'Body must be at least 100 characters';
        }


        if (!empty($error)) {
            $this->flash('error', $error);
            $this->saveOldValues();
            
            return $this->back();
        }

        $post = $this->postModel->find($id);

        $post->title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $post->summary = htmlspecialchars($summary, ENT_QUOTES, 'UTF-8');
        $post->body = $body;
        
        $post->save();

        $this->flash('success', 'Your post was updated successfully');
        return $this->route('posts.index');
    }

    /**
     * Delete a post.
     *
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function delete(Request $request, $id)
    {
        $post = $this->postModel->find($id);

        if (!$post) {
            return $this->error(404);
        }

        $post->delete();
        
        $this->flash('success', 'Your post was deleted successfully');
        return $this->route('posts.index');
    }
}