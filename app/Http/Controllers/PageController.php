<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Page, Client, Award, Product, Team, Milestone, CaseStudy};
use App\View\Components\{Clients, Awards, Products, Teams, Milestones, ContactUsForm, CaseStudies};
use Artesaos\SEOTools\Facades\SEOTools;

class PageController extends Controller
{
    public function index(Page $page){
        //dd($page);
        //$blocks = $this->load_blocks($page);
        $page->load('turnkey_solutions');
        $page->load('domain_solutions');
        $page_blocks = $this->page_blocks($page);
        
        SEOTools::setTitle($page->title);
        SEOTools::setDescription($page->meta_description);
        SEOTools::addImages(asset('assets/images/ss-og-image.jpg'));

        return view('pages.index' , compact('page','page_blocks'));
    }

    public function page_blocks(Page $page){
        $block_data = '';
        switch ($page->id) {
            case 5: //Our Clientele
                $clients = Client::active()->get();
                $clientComponentData = new Clients($clients);
                $block_data .= $clientComponentData->render()->with($clientComponentData->data());
                break;
            
            case 6: //Awards
                $awards = Award::active()->orderBy('year','DESC')->get();
                $awardsComponentData = new Awards($awards);
                $block_data .= $awardsComponentData->render()->with($awardsComponentData->data());
                break;

            case 7: //Teams
                $teams = Team::active()->orderBy('order')->get();
                $teamsComponentData = new Teams($teams);
                $block_data .= $teamsComponentData->render()->with($teamsComponentData->data());
                break;
            
            case 11: //ContactUs
                $contactUsFormComponentData = new ContactUsForm();
                $block_data .= $contactUsFormComponentData->render()->with($contactUsFormComponentData->data());
                break;
            
            case 13: //Products
                $products = Product::active()->orderBy('order')->get();
                $productsComponentData = new Products($products);
                $block_data .= $productsComponentData->render()->with($productsComponentData->data());
                break;
            case 22: //Milestones
                $milestones = Milestone::active()->orderBy('order')->get();
                $milestonesComponentData = new Milestones($milestones);
                $block_data .= $milestonesComponentData->render()->with($milestonesComponentData->data());
                break;
            case 23: //Case Studies
                $case_studies = CaseStudy::active()->orderBy('order')->get();
                $casestudiesComponentData = new CaseStudies($case_studies);
                $block_data .= $casestudiesComponentData->render()->with($casestudiesComponentData->data());
                break;
            default:
                # code...
                break;
        }

        return $block_data;
    }
}
