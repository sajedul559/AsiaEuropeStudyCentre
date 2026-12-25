<?php

namespace App\Http\Controllers\Admin\Newsletter;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\DataTables\SubscriberDataTable;
use App\DataTables\ContactMessageDataTable;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class NewsletterController extends Controller implements HasMiddleware
{
    /**
     * Provides middleware configurations for various page-related actions.
     *
     * @return array
     */
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('List Newsletr'), only: ['index']),
        ];
    }

    /**
     * Display a listing of the page.
     *
     * @param PageDataTable $dataTable
     * @return mixed
     */
    public function index(SubscriberDataTable $dataTable): mixed
    {
        setPageMeta('Subscribers');
        setPageMeta(__('List Subscribers'));

        return $dataTable->render('common.datatable');
    }

    public function getContactMessages(ContactMessageDataTable $dataTable): mixed
    {
        setPageMeta('Contact Messages');
        setPageMeta(__('List Contact Message'));

        return $dataTable->render('common.datatable');
    }
    // delete subscriber
    public function destroy(int $id){
        try{
            $subscriber = NewsletterSubscriber::find($id);
            if ($subscriber) {
                $subscriber->delete();
                sendFlash(__('Successfully Deleted'));
                return back();
            } else {
                sendFlash('Subscriber not found', 'error');
                return back();
            }
        }catch(\Exception $e){
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }
    public function deleteContactMessages(int $id){
        try{
            $contact_messages = ContactMessage::find($id);
            if ($contact_messages) {
                $contact_messages->delete();
                sendFlash(__('Successfully Deleted'));
                return back();
            } else {
                sendFlash('contact_message not found', 'error');
                return back();
            }
        }catch(\Exception $e){
            sendFlash($e->getMessage(), 'error');
            return back();
        }
    }
}
