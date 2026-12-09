#!/usr/bin/env python3
"""Compile a .po file to .mo (no gettext tools needed).
Usage: python3 tools/make-mo.py path/to/file.po [more.po ...]
Handles singular entries, with or without msgctxt."""
import ast, struct, sys

def parse(path):
    out, cur, key = {}, {}, None
    def flush():
        if 'msgid' in cur and cur.get('msgstr'):
            key_ = cur['msgctxt'] + '\x04' + cur['msgid'] if 'msgctxt' in cur else cur['msgid']
            out[key_] = cur['msgstr']
    for line in open(path, encoding='utf-8'):
        line = line.strip()
        if not line or line.startswith('#'):
            if not line and cur:
                flush(); cur.clear()
            continue
        for k in ('msgctxt', 'msgid', 'msgstr'):
            if line.startswith(k + ' '):
                if k in ('msgctxt', 'msgid') and 'msgid' in cur:
                    flush(); cur.clear()
                key = k; cur[k] = ast.literal_eval(line[len(k) + 1:]); break
        else:
            if line.startswith('"'):
                cur[key] += ast.literal_eval(line)
    flush()
    return out

def write_mo(msgs, path):
    keys = sorted(msgs)
    ids = b''.join(k.encode() + b'\0' for k in keys)
    strs = b''.join(msgs[k].encode() + b'\0' for k in keys)
    n = len(keys); ko = 7 * 4; vo = ko + n * 8; data = vo + n * 8
    koffs, voffs, o = [], [], 0
    for k in keys:
        b = k.encode(); koffs += [len(b), data + o]; o += len(b) + 1
    base = data + len(ids); o = 0
    for k in keys:
        b = msgs[k].encode(); voffs += [len(b), base + o]; o += len(b) + 1
    with open(path, 'wb') as f:
        f.write(struct.pack('Iiiiiii', 0x950412de, 0, n, ko, vo, 0, 0))
        f.write(struct.pack(f'{2*n}i', *koffs)); f.write(struct.pack(f'{2*n}i', *voffs))
        f.write(ids); f.write(strs)

for po in sys.argv[1:]:
    m = parse(po); write_mo(m, po[:-3] + '.mo'); print(po, len(m), 'strings')
