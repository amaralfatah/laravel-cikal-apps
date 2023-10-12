<?php

namespace App\Http\Controllers\Install;

use App\Http\Controllers\Controller;
use App\Utils\ModuleUtil;
use Illuminate\Http\Request;
use Module;
use ZipArchive;
use Illuminate\Support\Facades\Artisan;

class ModulesController extends Controller
{
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param  ModuleUtil  $moduleUtil
     * @return void
     */
    public function __construct(ModuleUtil $moduleUtil)
    {
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! auth()->user()->can('manage_modules')) {
            abort(403, 'Unauthorized action.');
        }

        $notAllowed = $this->moduleUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        //Get list of all modules.
        $modules = Module::toCollection()->toArray();

        foreach ($modules as $module => $details) {
            $modules[$module]['is_installed'] = $this->moduleUtil->isModuleInstalled($details['name']) ? true : false;

            //Get version information.
            if ($modules[$module]['is_installed']) {
                $modules[$module]['version'] = $this->moduleUtil->getModuleVersionInfo($details['name']);
            }

            //Install Link.
            try {
                $modules[$module]['install_link'] = action('\Modules\\'.$details['name'].'\Http\Controllers\InstallController@index');
            } catch (\Exception $e) {
	            dd( $e->getMessage() . $e->getCode() );
                $modules[$module]['install_link'] = '#';
            }

            //Update Link.
            try {
                $modules[$module]['update_link'] = action('\Modules\\'.$details['name'].'\Http\Controllers\InstallController@update');
            } catch (\Exception $e) {
	            dd( $e->getMessage() . $e->getCode() );
                $modules[$module]['update_link'] = '#';
            }

            //Uninstall Link.
            try {
                $modules[$module]['uninstall_link'] = action('\Modules\\'.$details['name'].'\Http\Controllers\InstallController@uninstall');
            } catch (\Exception $e) {
	            dd( $e->getMessage() . $e->getCode() );
                $modules[$module]['uninstall_link'] = '#';
            }
        }

        $is_demo = (config('app.env') == 'demo');
        $mods = $this->__available_modules();

        return view('install.modules.index')
            ->with(compact('modules', 'is_demo', 'mods'));

        //Option to uninstall

        //Option to activate/deactivate

        //Upload module.
    }

    public function regenerate()
    {
        if (! auth()->user()->can('manage_modules')) {
            abort(403, 'Unauthorized action.');
        }

        $notAllowed = $this->moduleUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        try {
            Artisan::call('module:publish');
            Artisan::call('passport:install --force');
            // Artisan::call('scribe:generate');

            $output = ['success' => 1,
                'msg' => __('lang_v1.success'),
            ];
        } catch (Exception $e) {
            $output = ['success' => 1,
                'msg' => $e->getMessage(),
            ];
        }

        return redirect()->back()->with('status', $output);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Activate/Deaactivate the specified module.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $module_name)
    {
        if (! auth()->user()->can('manage_modules')) {
            abort(403, 'Unauthorized action.');
        }

        $notAllowed = $this->moduleUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        try {
            $module = Module::find($module_name);

            //php artisan module:disable Blog
            if ($request->action_type == 'activate') {
                $module->enable();
            } elseif ($request->action_type == 'deactivate') {
                $module->disable();
            }

            $output = ['success' => true,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            $output = ['success' => false,
                'msg' => $e->getMessage(),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Deletes the module.
     *
     * @param  string  $module_name
     * @return \Illuminate\Http\Response
     */
    public function destroy($module_name)
    {
        if (! auth()->user()->can('manage_modules')) {
            abort(403, 'Unauthorized action.');
        }

        $notAllowed = $this->moduleUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        try {
            $module = Module::find($module_name);
            // $module->delete();

            $path = $module->getPath();

            die("To delete the module delete this folder <br/>" . $path . '<br/> Go back after deleting');

            $output = ['success' => true,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            $output = ['success' => false,
                'msg' => $e->getMessage(),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    /**
     * Upload the module.
     */
    public function uploadModule(Request $request)
    {
        $notAllowed = $this->moduleUtil->notAllowedInDemo();
        if (! empty($notAllowed)) {
            return $notAllowed;
        }

        try {

            //get zipped file
            $module = $request->file('module');
            $module_name = $module->getClientOriginalName();
            $module_name = str_replace('.zip', '', $module_name);

            //check if uploaded file is valid or not and and if not redirect back
            if ($module->getMimeType() != 'application/zip') {
                $output = ['success' => false,
                    'msg' => __('lang_v1.pls_upload_valid_zip_file'),
                ];

                return redirect()->back()->with(['status' => $output]);
            }

            //check if 'Modules' folder exist or not, if not exist create
            $path = '../Modules';
            if (! is_dir($path)) {
                mkdir($path, 0777, true);
            }

            //extract the zipped file in given path
            $zip = new ZipArchive();
            if ($zip->open($module) === true) {
                $zip->extractTo($path.'/');
                $zip->close();

                //Needs improvement

                // if(!(file_exists($path . '/' . $module_name . '/composer.json')
                //     && file_exists($path . '/' . $module_name . '/module.json')
                //     && file_exists($path . '/' . $module_name . '/Config/config.php'))){
                //         \File::deleteDirectory($path . '/' . $module_name);
                // }
            }

            $output = ['success' => true,
                'msg' => __('lang_v1.success'),
            ];
        } catch (Exception $e) {
            $output = ['success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()->back()->with(['status' => $output]);
    }

    private function __available_modules()
    {
	    return serialize( array(
		    0  =>
			    array(
				    'n'  => 'Essentials',
				    'dn' => 'Essentials Module',
				    'u'  => 'https://qlok.app/recommends/essential-app/',
				    'd'  => 'Essentials features for every growing businesses.',
			    ),
		    1  =>
			    array(
				    'n'  => 'Superadmin',
				    'dn' => 'Superadmin Module',
				    'u'  => 'https://qlok.app/recommends/superadmin-app/',
				    'd'  => 'Turn your POS to SaaS application and start earning by selling subscriptions',
			    ),
		    2  =>
			    array(
				    'n'  => 'Woocommerce',
				    'dn' => 'Woocommerce Module',
				    'u'  => 'https://qlok.app/recommends/woocommerce-app/',
				    'd'  => 'Sync your Woocommerce store with POS',
			    ),
		    3  =>
			    array(
				    'n'  => 'Manufacturing',
				    'dn' => 'Manufacturing Module',
				    'u'  => 'https://qlok.app/recommends/manufacturing-app/',
				    'd'  => 'Manufacture products from raw materials, organise recipe & ingredients',
			    ),
		    4  =>
			    array(
				    'n'  => 'Project',
				    'dn' => 'Project Module',
				    'u'  => 'https://qlok.app/recommends/project-app/',
				    'd'  => 'Manage Projects, tasks, tasks time logs, activities and much more.',
			    ),
		    5  =>
			    array(
				    'n'  => 'Repair',
				    'dn' => 'Repair Module',
				    'u'  => 'https://qlok.app/recommends/repair-app/',
				    'd'  => 'Repair module helps with complete repair service management of electronic goods like Cellphone, Computers, Desktops, Tablets, Television, Watch, Wireless devices, Printers, Electronic instruments and many more similar devices which you can imagine!',
			    ),
		    6  =>
			    array(
				    'n'  => 'Crm',
				    'dn' => 'CRM Module',
				    'u'  => 'https://qlok.app/product/crm-module-for-qlokapp/',
				    'd'  => 'Customer relationship management module',
			    ),
		    7  =>
			    array(
				    'n'  => 'ProductCatalogue',
				    'dn' => 'ProductCatalogue',
				    'u'  => 'https://qlok.app',
				    'd'  => 'Digital Product catalogue Module',
			    ),
		    8  =>
			    array(
				    'n'  => 'Accounting',
				    'dn' => 'Accounting Module',
				    'u'  => 'https://qlok.app/product/accounting-bookkeeping-module-for-qlokapp/',
				    'd'  => 'Accounting & Book keeping module for UltimatePOS',
			    ),
		    9  =>
			    array(
				    'n'  => 'AiAssistance',
				    'dn' => 'AiAssistance Module',
				    'u'  => 'https://qlok.app/product/ai-assistance-module-for-qlokapp/',
				    'd'  => 'AI Assistant module for UltimatePOS. This module used openAI API to help with in copywriting & reporting',
			    ),
		    10 =>
			    array(
				    'n'  => 'AssetManagement',
				    'dn' => 'AssetManagement Module',
				    'u'  => 'https://qlok.app/product/asset-management-module-for-qlokapp/',
				    'd'  => 'Useful for managing all kinds of assets.',
			    ),
		    11 =>
			    array(
				    'n'  => 'Cms',
				    'dn' => 'Cms Module',
				    'u'  => 'https://qlok.app/product/qlokapp-cms-module/',
				    'd'  => 'Mini CMS (content management system) Module for UltimatePOS to help manage all frontend contents like Landing page, Blogs, Contact us & many other pages.',
			    ),
		    12 =>
			    array(
				    'n'  => 'Connector',
				    'dn' => 'Connector/API Module',
				    'u'  => 'https://qlok.app/product/rest-api-module-for-qlokapp/',
				    'd'  => 'Provide the API for POS.',
			    ),
		    13 =>
			    array(
				    'n'  => 'Spreadsheet',
				    'dn' => 'Spreadsheet Module',
				    'u'  => 'https://qlok.app/product/spreadsheet-module-for-qlokapp/',
				    'd'  => 'Allows you to create spreadsheet and share with employees, roles & todos',
			    ),
	    ) );
    }
}
