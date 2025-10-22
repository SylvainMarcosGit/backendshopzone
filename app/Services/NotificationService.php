<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send email notification.
     */
    public function sendEmail(string $to, string $subject, string $template, array $data = []): bool
    {
        try {
            Mail::send($template, $data, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
            
            return true;
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send welcome email to new user.
     */
    public function sendWelcomeEmail(User $user): bool
    {
        $data = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];

        return $this->sendEmail(
            $user->email,
            'Bienvenue sur ShopZone',
            'emails.welcome',
            $data
        );
    }

    /**
     * Send shop approval notification.
     */
    public function sendShopApprovalNotification(User $user, bool $approved): bool
    {
        $subject = $approved ? 'Votre boutique a été approuvée' : 'Votre boutique a été rejetée';
        $template = $approved ? 'emails.shop-approved' : 'emails.shop-rejected';
        
        $data = [
            'name' => $user->name,
            'shop_name' => $user->shop?->name ?? 'Votre boutique',
            'approved' => $approved,
        ];

        return $this->sendEmail(
            $user->email,
            $subject,
            $template,
            $data
        );
    }

    /**
     * Send product approval notification.
     */
    public function sendProductApprovalNotification(User $user, string $productName, bool $approved): bool
    {
        $subject = $approved ? 'Votre produit a été approuvé' : 'Votre produit a été rejeté';
        $template = $approved ? 'emails.product-approved' : 'emails.product-rejected';
        
        $data = [
            'name' => $user->name,
            'product_name' => $productName,
            'approved' => $approved,
        ];

        return $this->sendEmail(
            $user->email,
            $subject,
            $template,
            $data
        );
    }

    /**
     * Send password reset notification.
     */
    public function sendPasswordResetNotification(User $user, string $token): bool
    {
        $data = [
            'name' => $user->name,
            'reset_url' => url('/reset-password?token=' . $token),
        ];

        return $this->sendEmail(
            $user->email,
            'Réinitialisation de votre mot de passe',
            'emails.password-reset',
            $data
        );
    }

    /**
     * Send admin notification for new shop registration.
     */
    public function notifyAdminsNewShop(User $shopOwner): bool
    {
        $admins = User::where('role', 'admin')->get();
        
        foreach ($admins as $admin) {
            $data = [
                'admin_name' => $admin->name,
                'shop_owner_name' => $shopOwner->name,
                'shop_name' => $shopOwner->shop?->name ?? 'Nouvelle boutique',
                'shop_email' => $shopOwner->email,
            ];

            $this->sendEmail(
                $admin->email,
                'Nouvelle boutique en attente d\'approbation',
                'emails.admin.new-shop',
                $data
            );
        }
        
        return true;
    }

    /**
     * Send admin notification for new product.
     */
    public function notifyAdminsNewProduct(User $merchant, string $productName): bool
    {
        $admins = User::where('role', 'admin')->get();
        
        foreach ($admins as $admin) {
            $data = [
                'admin_name' => $admin->name,
                'merchant_name' => $merchant->name,
                'product_name' => $productName,
                'shop_name' => $merchant->shop?->name ?? 'Boutique inconnue',
            ];

            $this->sendEmail(
                $admin->email,
                'Nouveau produit en attente d\'approbation',
                'emails.admin.new-product',
                $data
            );
        }
        
        return true;
    }

    /**
     * Send system notification to user.
     */
    public function sendSystemNotification(User $user, string $title, string $message, string $type = 'info'): bool
    {
        // This could be extended to use a notification system like Pusher, Firebase, etc.
        Log::info("System notification for user {$user->id}: {$title} - {$message}");
        
        // For now, we'll just log it. In a real application, you might want to:
        // 1. Store in database
        // 2. Send push notification
        // 3. Send real-time notification via WebSocket
        
        return true;
    }

    /**
     * Send bulk notification to users by role.
     */
    public function sendBulkNotification(string $role, string $subject, string $template, array $data = []): bool
    {
        $users = User::where('role', $role)->get();
        
        foreach ($users as $user) {
            $userData = array_merge($data, ['name' => $user->name]);
            $this->sendEmail($user->email, $subject, $template, $userData);
        }
        
        return true;
    }
}
