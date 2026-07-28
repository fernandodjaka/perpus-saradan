import re

def check_depth(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Strip comments to avoid false matches
    content = re.sub(r'<!--.*?-->', '', content, flags=re.DOTALL)
    content = re.sub(r'{{--.*?--}}', '', content, flags=re.DOTALL)

    # Tag pattern matching HTML tags
    tag_pattern = re.compile(r'</?([a-zA-Z0-9:-]+)(?:\s+[^>]*?)?>', re.DOTALL)
    
    stack = []
    ignored_tags = {'img', 'input', 'br', 'hr', 'link', 'meta', 'svg', 'path', 'rect', 'circle', 'line', 'polyline', 'polygon', 'use', 'defs', 'g'}
    
    matches = list(tag_pattern.finditer(content))
    total_matches = len(matches)
    
    for idx, match in enumerate(matches):
        tag_text = match.group(0)
        tag_name = match.group(1).lower()
        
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
            
            # Check stack depth
            if len(stack) == 0 and idx < total_matches - 1:
                # Check if the remaining matches contain any non-ignored tags
                has_more_tags = False
                for next_match in matches[idx+1:]:
                    next_tag_name = next_match.group(1).lower()
                    if next_tag_name not in ignored_tags:
                        has_more_tags = True
                        break
                if has_more_tags:
                    next_line_num = content[:matches[idx+1].start()].count('\n') + 1
                    next_line_text = content.split('\n')[next_line_num - 1].strip()
                    print(f"WARNING: Stack depth reached 0 at line {line_num} (closed </{tag_name}>), but there are more elements afterwards! This creates multiple root elements.")
                    print(f"Next tag starts around line {next_line_num}: {next_line_text}")
                    return False
        else:
            stack.append((tag_name, line_num, line_content))
            
    if stack:
        print("Unclosed tags remaining:")
        for tag_name, line_num, line_content in stack:
            print(f"  <{tag_name}> opened at line {line_num}: {line_content.strip()}")
        return False
        
    print("All tags are perfectly balanced and stack depth is correct!")
    return True

if __name__ == '__main__':
    check_depth(r"d:\project\perpus\resources\views\livewire\admin-books.blade.php")
