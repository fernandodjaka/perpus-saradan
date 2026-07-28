with open(r"d:\project\perpus\resources\views\livewire\admin-books.blade.php", "rb") as f:
    content = f.read()

print("First 50 bytes:")
print(content[:50])
print("\nLast 50 bytes:")
print(content[-50:])
