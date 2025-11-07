<?php

namespace App\Livewire;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class HomeLivewire extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $auth;
    public $search = '';
    public $filterType = '';
    public $filterCategory = '';
    public $sortBy = 'latest';

    // Add Transaction
    public $addTransactionType = 'expense';
    public $addTransactionTitle;
    public $addTransactionAmount;
    public $addTransactionDate;
    public $addTransactionCategory;
    public $addTransactionDescription;

    // Edit Transaction
    public $editTransactionId;
    public $editTransactionType;
    public $editTransactionTitle;
    public $editTransactionAmount;
    public $editTransactionDate;
    public $editTransactionCategory;
    public $editTransactionDescription;

    // Delete Transaction
    public $deleteTransactionId;
    public $deleteTransactionTitle;
    public $deleteTransactionConfirmTitle;

    public function mount()
    {
        $this->auth = Auth::user();
        $this->addTransactionDate = date('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Transaction::where('user_id', $this->auth->id);

        // Search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'ilike', '%' . $this->search . '%')
                  ->orWhere('description', 'ilike', '%' . $this->search . '%');
            });
        }

        // Filter by type
        if ($this->filterType) {
            $query->where('type', $this->filterType);
        }

        // Filter by category
        if ($this->filterCategory) {
            $query->where('category', $this->filterCategory);
        }

        // Sort
        if ($this->sortBy === 'latest') {
            $query->orderBy('transaction_date', 'desc')->orderBy('created_at', 'desc');
        } elseif ($this->sortBy === 'oldest') {
            $query->orderBy('transaction_date', 'asc')->orderBy('created_at', 'asc');
        } elseif ($this->sortBy === 'highest') {
            $query->orderBy('amount', 'desc');
        } elseif ($this->sortBy === 'lowest') {
            $query->orderBy('amount', 'asc');
        }

        $transactions = $query->paginate(20);

        // Statistics
        $totalIncome = Transaction::where('user_id', $this->auth->id)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::where('user_id', $this->auth->id)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // Categories
        $categories = Transaction::where('user_id', $this->auth->id)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        $data = [
            'transactions' => $transactions,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'balance' => $balance,
            'categories' => $categories
        ];

        return view('livewire.home-livewire', $data);
    }

    public function addTransaction()
    {
        $this->validate([
            'addTransactionType' => 'required|in:income,expense',
            'addTransactionTitle' => 'required|string|max:255',
            'addTransactionAmount' => 'required|numeric|min:0',
            'addTransactionDate' => 'required|date',
            'addTransactionCategory' => 'nullable|string|max:100',
            'addTransactionDescription' => 'nullable|string',
        ]);

        Transaction::create([
            'user_id' => $this->auth->id,
            'type' => $this->addTransactionType,
            'title' => $this->addTransactionTitle,
            'amount' => $this->addTransactionAmount,
            'transaction_date' => $this->addTransactionDate,
            'category' => $this->addTransactionCategory,
            'description' => $this->addTransactionDescription,
        ]);

        $this->reset([
            'addTransactionType',
            'addTransactionTitle',
            'addTransactionAmount',
            'addTransactionCategory',
            'addTransactionDescription'
        ]);
        $this->addTransactionType = 'expense';
        $this->addTransactionDate = date('Y-m-d');

        $this->dispatch('closeModal', id: 'addTransactionModal');
        $this->dispatch('showAlert', 
            type: 'success', 
            title: 'Berhasil!', 
            message: 'Transaksi berhasil ditambahkan.'
        );
    }

    public function prepareEditTransaction($id)
    {
        $transaction = Transaction::where('id', $id)->first();
        if (!$transaction) {
            return;
        }

        $this->editTransactionId = $transaction->id;
        $this->editTransactionType = $transaction->type;
        $this->editTransactionTitle = $transaction->title;
        $this->editTransactionAmount = $transaction->amount;
        $this->editTransactionDate = $transaction->transaction_date;
        $this->editTransactionCategory = $transaction->category;
        $this->editTransactionDescription = $transaction->description;

        $this->dispatch('showModal', id: 'editTransactionModal');
    }

    public function editTransaction()
    {
        $this->validate([
            'editTransactionType' => 'required|in:income,expense',
            'editTransactionTitle' => 'required|string|max:255',
            'editTransactionAmount' => 'required|numeric|min:0',
            'editTransactionDate' => 'required|date',
            'editTransactionCategory' => 'nullable|string|max:100',
            'editTransactionDescription' => 'nullable|string',
        ]);

        $transaction = Transaction::where('id', $this->editTransactionId)->first();
        if (!$transaction) {
            $this->addError('editTransactionTitle', 'Data transaksi tidak tersedia.');
            return;
        }

        $transaction->type = $this->editTransactionType;
        $transaction->title = $this->editTransactionTitle;
        $transaction->amount = $this->editTransactionAmount;
        $transaction->transaction_date = $this->editTransactionDate;
        $transaction->category = $this->editTransactionCategory;
        $transaction->description = $this->editTransactionDescription;
        $transaction->save();

        $this->reset([
            'editTransactionId',
            'editTransactionType',
            'editTransactionTitle',
            'editTransactionAmount',
            'editTransactionDate',
            'editTransactionCategory',
            'editTransactionDescription'
        ]);

        $this->dispatch('closeModal', id: 'editTransactionModal');
        $this->dispatch('showAlert', 
            type: 'success', 
            title: 'Berhasil!', 
            message: 'Transaksi berhasil diperbarui.'
        );
    }

    public function prepareDeleteTransaction($id)
    {
        $transaction = Transaction::where('id', $id)->first();
        if (!$transaction) {
            return;
        }

        $this->deleteTransactionId = $transaction->id;
        $this->deleteTransactionTitle = $transaction->title;
        $this->dispatch('showModal', id: 'deleteTransactionModal');
    }

    public function deleteTransaction()
    {
        if ($this->deleteTransactionConfirmTitle !== $this->deleteTransactionTitle) {
            $this->addError('deleteTransactionConfirmTitle', 'Judul konfirmasi tidak sesuai.');
            return;
        }

        Transaction::destroy($this->deleteTransactionId);
        
        $this->reset([
            'deleteTransactionId',
            'deleteTransactionTitle',
            'deleteTransactionConfirmTitle'
        ]);

        $this->dispatch('closeModal', id: 'deleteTransactionModal');
        $this->dispatch('showAlert', 
            type: 'success', 
            title: 'Berhasil!', 
            message: 'Transaksi berhasil dihapus.'
        );
    }
}