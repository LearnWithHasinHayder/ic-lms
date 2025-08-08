<?php 

class IC_LMS_REST_API{
    const NS = 'ic-lms/v1';
    public function __construct() {
		add_action('rest_api_init', [$this, 'register_routes']);
	}

    function register_routes(){
        register_rest_route(self::NS, '/episode/bookmark', [
			'methods' => 'POST',
			'callback' => [$this, 'handle_bookmark'],
			'permission_callback' => function () {
				return is_user_logged_in();
			},
			'args' => [
				'chapter_id' => [ 'required' => true, 'type' => 'integer' ],
				'ep' => [ 'required' => true, 'type' => 'integer' ],
				'bookmarked' => [ 'required' => true, 'type' => 'boolean' ],
			],
		]);

        register_rest_route(self::NS, '/episode/complete', [
			'methods' => 'POST',
			'callback' => [$this, 'handle_complete'],
			'permission_callback' => function () {
				return is_user_logged_in();
			},
			'args' => [
				'chapter_id' => [ 'required' => true, 'type' => 'integer' ],
				'ep' => [ 'required' => true, 'type' => 'integer' ],
				'completed' => [ 'required' => true, 'type' => 'boolean' ],
			],
		]);
    }

    private function update_user_flag($user_id, $meta_key, $chapter_id, $ep, $flag) {
        $list = get_user_meta($user_id, $meta_key, true);
		if (!is_array($list)) {
			$list = [];
		}
		$key = sprintf('%d:%d', $chapter_id, $ep); //1:3
        // $key = $chapter_id.":".$ep;
		$idx = array_search($key, $list, true);
		if ($flag) {
			if ($idx === false) {
				$list[] = $key;
			}
		} else {
			if ($idx !== false) {
				array_splice($list, $idx, 1);
			}
		}
		update_user_meta($user_id, $meta_key, array_values($list));
		return $list;
    }

    public function handle_bookmark(WP_REST_Request $req) {
        $user_id = get_current_user_id();
        $chapter_id = intval($req->get_param('chapter_id'));
		$ep = intval($req->get_param('ep'));
		$bookmarked = filter_var($req->get_param('bookmarked'), FILTER_VALIDATE_BOOLEAN);
        if ($chapter_id <= 0 || $ep <= 0) {
			return new WP_Error('invalid_params', 'Invalid chapter or episode', ['status' => 400]);
		}

        $list = $this->update_user_flag($user_id, 'ic_lms_bookmarks', $chapter_id, $ep, $bookmarked);
        return new WP_REST_Response(['ok' => true, 'bookmarks' => $list], 200);
    }

    public function handle_complete(WP_REST_Request $req) {
		$user_id = get_current_user_id();
		$chapter_id = intval($req->get_param('chapter_id'));
		$ep = intval($req->get_param('ep'));
		$completed = filter_var($req->get_param('completed'), FILTER_VALIDATE_BOOLEAN);

		if ($chapter_id <= 0 || $ep <= 0) {
			return new WP_Error('invalid_params', 'Invalid chapter or episode', ['status' => 400]);
		}
		$list = $this->update_user_flag($user_id, 'ic_lms_completed', $chapter_id, $ep, $completed);
		return new WP_REST_Response(['ok' => true, 'completed' => $list], 200);
	}

}

new IC_LMS_REST_API();