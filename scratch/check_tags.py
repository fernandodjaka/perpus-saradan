import re

def check_html_balance(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Strip comments to avoid false matches
    content = re.sub(r'<!--.*?-->', '', content, flags=re.DOTALL)
    content = re.sub(r'{{--.*?--}}', '', content, flags=re.DOTALL)

    # Tag pattern matching multiline tags
    tag_pattern = re.compile(r'</?([a-zA-Z0-9:-]+)(?:\s+[^>]*?)?>', re.DOTALL)
    
    stack = []
    ignored_tags = {'img', 'input', 'br', 'hr', 'link', 'meta', 'svg', 'path', 'rect', 'circle', 'line', 'polyline', 'polygon', 'use', 'defs', 'g'}
    
    # We will search matches across the whole content
    for match in tag_pattern.finditer(content):
        tag_text = match.group(0)
        tag_name = match.group(1).lower()
        
        # Calculate line number
        start_pos = match.start()
        line_num = content[:start_pos].count('\n') + 1
        line_content = content.split('\n')[line_num - 1]
        
        if tag_name in ignored_tags:
            continue
        if tag_text.endswith('/>'):
            continue
            
        is_closing = tag_text.startswith('</')
        
        if is_closing:
            if not stack:
                print(f"Error: Closing tag </{tag_name}> found with no opening tag at line {line_num}: {line_content.strip()}")
                return False
            opened_name, opened_line, opened_line_content = stack.pop()
            if opened_name != tag_name:
                print(f"Mismatched tag: Opened <{opened_name}> at line {opened_line} ({opened_line_content.strip()}) but closed with </{tag_name}> at line {line_num} ({line_content.strip()})")
                return False
        else:
            stack.append((tag_name, line_num, line_content))
            
    if stack:
        print("Unclosed tags remaining:")
        for tag_name, line_num, line_content in stack:
            print(f"  <{tag_name}> opened at line {line_num}: {line_content.strip()}")
        return False
        
    print("All tags are perfectly balanced!")
    return True

if __name__ == '__main__':
    check_html_balance(r"d:\project\perpus\resources\views\livewire\admin-books.blade.php")
