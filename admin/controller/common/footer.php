<?php

class ControllerCommonFooter extends Controller {
	public function index() {
		$this->load->language('common/footer');

		if ($this->user->isLogged() && isset($this->request->get['user_token']) && ($this->request->get['user_token'] == $this->session->data['user_token'])) {
			$version = VERSION;
			$file = DIR_SYSTEM . '../version.json';

			if (is_file($file) && is_readable($file)) {
				$build = json_decode(file_get_contents($file), true);

				if (
					isset($build['version'], $build['commit']) &&
					$build['version'] === VERSION &&
					is_string($build['commit']) &&
					preg_match('/^[a-f0-9]{40}$/D', $build['commit'])
				) {
					$version .= '+' . substr($build['commit'], 0, 8);
				}
			}

			$data['text_version'] = sprintf($this->language->get('text_version'), $version);
		} else {
			$data['text_version'] = '';
		}

		return $this->load->view('common/footer', $data);
	}
}
