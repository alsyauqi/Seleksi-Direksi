<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = \Config\Services::session();
    }

    protected function redirectGuestToHome()
    {
        session()->setFlashdata('error', 'Gunakan alamat akses portal yang diberikan panitia untuk masuk.');

        return redirect()->to('/');
    }

    /**
     * @param list<int> $candidateIds
     * @return array<int, string>
     */
    protected function candidateOccupations(array $candidateIds): array
    {
        if ($candidateIds === []) {
            return [];
        }

        $builder = db_connect()->table('candidate_registration_forms')
            ->select('candidate_id, form_data')
            ->whereIn('candidate_id', $candidateIds);

        $occupations = [];
        foreach ($builder->get()->getResultArray() as $record) {
            $formData = json_decode($record['form_data'], true);
            $occupation = is_array($formData) && is_scalar($formData['occupation'] ?? null)
                ? trim((string) $formData['occupation'])
                : '';
            $occupations[(int) $record['candidate_id']] = $occupation;
        }

        return $occupations;
    }
}
