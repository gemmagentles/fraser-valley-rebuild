#!/usr/bin/env python3
"""Generates the theme's block patterns (wp-content/themes/fvg/patterns/*.php).

Patterns are written as PHP so images can point at the theme folder.
Every section is a Group with templateLock "contentOnly", and lock_down() adds
locks to what's inside: volunteers can change words and pictures, but can't
delete a section or break its layout.

Run: python3 tools/build-patterns.py
"""
import json
import os
import re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, "wp-content", "themes", "fvg", "patterns")


def attrs(d):
    return (" " + json.dumps(d, separators=(",", ":"), ensure_ascii=False)) if d else ""


def img(file, alt, cls="", extra=None, size="full"):
    a = {"sizeSlug": size, "linkDestination": "none"}
    if cls:
        a["className"] = cls
    if extra:
        a.update(extra)
    c = f"wp-block-image size-{size}" + (f" {cls}" if cls else "")
    return (f"<!-- wp:image{attrs(a)} -->\n"
            f'<figure class="{c}"><img src="<?php echo fvg_img( \'{file}\' ); ?>" alt="{alt}"/></figure>\n'
            f"<!-- /wp:image -->")


def h(level, text, align=None, extra=None, anchor=None):
    a = {"level": level} if level != 2 else {}
    cls = ["wp-block-heading"]
    if align:
        a["textAlign"] = align
        cls.append(f"has-text-align-{align}")
    if extra:
        a.update(extra)
        if "textColor" in extra:
            cls += [f"has-{extra['textColor']}-color", "has-text-color"]
        if "fontSize" in extra:
            cls.append(f"has-{extra['fontSize']}-font-size")
    at = f' id="{anchor}"' if anchor else ""
    return f"<!-- wp:heading{attrs(a)} -->\n<h{level} class=\"{' '.join(cls)}\"{at}>{text}</h{level}>\n<!-- /wp:heading -->"


def p(text, align=None, cls=None, size=None, name=None):
    a, c = {}, []
    if name:
        a["metadata"] = {"name": name}
    if align:
        a["align"] = align
        c.append(f"has-text-align-{align}")
    if cls:
        a["className"] = cls
        c.append(cls)
    if size:
        a["fontSize"] = size
        c.append(f"has-{size}-font-size")
    ca = f' class="{" ".join(c)}"' if c else ""
    return f"<!-- wp:paragraph{attrs(a)} -->\n<p{ca}>{text}</p>\n<!-- /wp:paragraph -->"


def divider(left=False):
    cls = "fvg-divider" + (" is-left" if left else "")
    return (f'<!-- wp:separator {{"className":"{cls}"}} -->\n'
            f'<hr class="wp-block-separator has-alpha-channel-opacity {cls}"/>\n<!-- /wp:separator -->')


def ul(items, cls=None):
    a = {"className": cls} if cls else {}
    ca = f' class="wp-block-list {cls}"' if cls else ' class="wp-block-list"'
    def one(i):
        if isinstance(i, tuple):
            return f'<!-- wp:list-item {{"className":"{i[1]}"}} -->\n<li class="{i[1]}">{i[0]}</li>\n<!-- /wp:list-item -->'
        return f"<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->"
    li = "\n\n".join(one(i) for i in items)
    return f"<!-- wp:list{attrs(a)} -->\n<ul{ca}>{li}</ul>\n<!-- /wp:list -->"


def button(text, href, align="left"):
    return (f'<!-- wp:buttons {{"layout":{{"type":"flex","justifyContent":"{align}"}}}} -->\n'
            f'<div class="wp-block-buttons"><!-- wp:button -->\n'
            f'<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{href}">{text}</a></div>\n'
            f"<!-- /wp:button --></div>\n<!-- /wp:buttons -->")


def new_tab(url, text):
    """A link that opens a new tab and says so to screen readers. The icon comes from theme.css."""
    return f'<a href="{url}" target="_blank" rel="noreferrer noopener">{text}<span class="screen-reader-text"> (opens in a new tab)</span></a>'


def group(inner, bg=None, text=None, pad=("50", "50"), cls=None, align="full", lock=True, layout=None, tag="section", label=None, name=None, allowed=None, hidden=False):
    a = {"tagName": tag} if tag != "div" else {}
    if lock:
        a["templateLock"] = "contentOnly"
    if allowed is not None:
        a["allowedBlocks"] = allowed
    if name:
        a["metadata"] = {"name": name}
    if hidden:
        # WordPress's own Hide setting: the block stays in the editor but isn't on the page.
        a.setdefault("metadata", {})["blockVisibility"] = False
    if align:
        a["align"] = align
    if cls:
        a["className"] = cls
    if label:
        a["ariaLabel"] = label
    style = {}
    if pad:
        style = {"spacing": {"padding": {"top": "0" if pad[0] == "0" else f"var:preset|spacing|{pad[0]}", "bottom": "0" if pad[1] == "0" else f"var:preset|spacing|{pad[1]}"}}}
        a["style"] = style
    if bg:
        a["backgroundColor"] = bg
    if text:
        a["textColor"] = text
    a["layout"] = layout or {"type": "constrained"}
    c = ["wp-block-group"]
    if align:
        c.append(f"align{align}")
    if cls:
        c.append(cls)
    if text:
        c += [f"has-{text}-color"]
    if bg:
        c += [f"has-{bg}-background-color"]
    if text:
        c.append("has-text-color")
    if bg:
        c.append("has-background")
    st = f' style="padding-top:{'0' if pad[0] == '0' else f'var(--wp--preset--spacing--{pad[0]})'};padding-bottom:{'0' if pad[1] == '0' else f'var(--wp--preset--spacing--{pad[1]})'}"' if pad else ""
    al = f' aria-label="{label}"' if label else ""
    return f"<!-- wp:group{attrs(a)} -->\n<{tag} class=\"{' '.join(c)}\"{st}{al}>{inner}</{tag}>\n<!-- /wp:group -->"


def cols(columns, cls=None, align="wide", gap=None):
    a = {}
    if align:
        a["align"] = align
    if cls:
        a["className"] = cls
    if gap:
        a["style"] = {"spacing": {"blockGap": {"left": gap, "top": gap}}}
    c = ["wp-block-columns"] + ([f"align{align}"] if align else []) + ([cls] if cls else [])
    body = "\n\n".join(columns)
    return f"<!-- wp:columns{attrs(a)} -->\n<div class=\"{' '.join(c)}\">{body}</div>\n<!-- /wp:columns -->"


def col(inner, bg=None, pad=None, valign=None, width=None, cls=None):
    a, c, st = {}, ["wp-block-column"], []
    if cls:
        a["className"] = cls
    if valign:
        a["verticalAlignment"] = valign
        c.append(f"is-vertically-aligned-{valign}")
    if width:
        a["width"] = width
        st.append(f"flex-basis:{width}")
    if pad:
        a["style"] = {"spacing": {"padding": {"top": pad, "right": pad, "bottom": pad, "left": pad}}}
        cv = pad.replace("var:preset|spacing|", "var(--wp--preset--spacing--") + (")" if pad.startswith("var:") else "")
        st.append(f"padding-top:{cv};padding-right:{cv};padding-bottom:{cv};padding-left:{cv}")
    if bg:
        a["backgroundColor"] = bg
        c += [f"has-{bg}-background-color", "has-background"]
    if cls:
        c.append(cls)
    s = f' style="{";".join(st)}"' if st else ""
    return f"<!-- wp:column{attrs(a)} -->\n<div class=\"{' '.join(c)}\"{s}>{inner}</div>\n<!-- /wp:column -->"


def details(question, answer, opened=False):
    a = {"showContent": True} if opened else {}
    return (f'<!-- wp:details{attrs(a)} -->\n<details class="wp-block-details"{" open" if opened else ""}><summary>{question}</summary>'
            f"{p(answer)}</details>\n<!-- /wp:details -->")


def j(*parts):
    return "\n\n".join(parts)


BLOCK = re.compile(r"<!-- (/?)wp:(\S+)(?: (\{.*?\}))? (/?)-->")


def lock_down(markup, name=None):
    """Lock every section so only admins can change its layout.

    templateLock "contentOnly" isn't enough: WordPress shows everyone an "Edit pattern"
    button that switches it off. So blocks also get a lock against moving and
    deleting, and containers get templateLock "all" so nothing can be added or removed
    inside. Repeated containers (cards, years, questions) rely on that alone: an admin unlocks
    the grid once, then can duplicate or delete any of them.
    Lists stay open, so volunteers can still add and remove list items.
    """
    text_sections = set()  # Where each section with its own paragraph starts.
    stack = []
    for m in BLOCK.finditer(markup):
        if m[1]:
            stack.pop()
            continue
        if len(stack) == 1 and m[2] == "paragraph":
            text_sections.add(stack[0])
        if not m[4]:
            stack.append(m.start())

    depth = 0

    def one(m):
        nonlocal depth
        if m[1]:
            depth -= 1
            return m[0]
        a = json.loads(m[3]) if m[3] else {}
        if m[4]:  # Self-closing: a reference to another pattern.
            return m[0]
        container = m[2] in ("group", "columns", "column")
        if depth < 2 or not (container or m[2] in ("list-item", "details")):
            a["lock"] = {"move": True, "remove": True}
        if depth == 0:
            # Text can run to another paragraph. Nothing else can be added.
            a["allowedBlocks"] = ["core/paragraph"] if m.start() in text_sections else []
            if name:
                a.setdefault("metadata", {"name": name})
        elif container:
            a["templateLock"] = "all"
        depth += 1
        return f"<!-- wp:{m[2]}{attrs(a)} -->"

    return BLOCK.sub(one, markup)


PAT = {}


def pattern(slug, title, desc, body, cats=("fvg-sections",), extra_headers=""):
    PAT[slug] = (title, desc, body, cats, extra_headers)


# ---------- Sections ----------
INTRO_P = ("Our club is made up of our men’s team, founded in 2014, our women’s team, founded in 2017, "
           "and a vibrant social scene. We have been going strong for years now, and are the second oldest "
           "football club in Vancouver. We have many events on and off the pitch and we encourage our members, "
           "whether novice or All Stars, to become part of our growing family and community here in Vancouver. "
           "Follow us on our socials to keep up with us throughout the year.")

pattern("intro", "Page intro with headline", "Big page heading, divider and intro text on sand.",
        group(j(h(1, "Fraser Valley Gaels Gaelic Football Club", "center"), divider(), p(INTRO_P, "center")),
              bg="sand", pad=("50", "50"), cls="fvg-reveal"))

pattern("accolades", "Season accolades", "Headings and lists of the season’s titles.",
        group(j(h(2, "2025 football accolades", "center"),
                p("<strong>Men’s</strong>: Senior Championship Winners", "center"),
                h(2, "2024 football accolades", "center"),
                p("<strong>Men’s</strong>: Spring League Intermediate Winners, Junior Championship Winners, Intermediate Championship Winners", "center"),
                p("<strong>Women’s</strong>: Spring League Junior Winners, West Coast Sevens Junior Winners, Canadian Championship Junior Winners", "center")),
              bg="sand", pad=("20", "50"), cls="fvg-accolades"))

pattern("honours-strip", "Honours strip", "Recent titles in a row, each with a round logo, lying over the top of the banner photo.",
        group(j(group(h(2, "Our latest competition wins", "center"), bg="blue", text="white", pad=("30", "30"), cls="fvg-honours__bar", lock=False, tag="div"),
                group(ul([("<em>2026 · Women’s Junior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2025 · Men’s Senior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Men’s Intermediate</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Men’s Junior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Women’s Junior</em>Canadian Championship", "has-award-logo award-canadian-championship"),
                  ("<em>2024 · Women’s Junior</em>West Coast Sevens", "has-award-logo award-west-coast-sevens")]), pad=("40", "40"), cls="fvg-honours__strip", lock=False, tag="div", layout={"type": "constrained", "contentSize": "1160px"})),
              bg="blue", text="white", pad=("0", "0"), cls="fvg-honours", label="Club honours",
              layout={"type": "constrained", "contentSize": "1160px"}))

pattern("banner", "Full-width banner photo", "A full-width photo with a gentle settle-in motion.",
        group(img("team-trophies.webp", "Two Fraser Valley Gaels players holding championship trophies"),
              pad=None, cls="fvg-banner", layout={"type": "default"}, tag="div"))

def pillar(title, text, icon):
    return col(j(h(2, title, "center"), divider(), p(text, "center"),
                 img(icon, "", extra={"align": "center"}) .replace('class="wp-block-image size-full"', 'class="wp-block-image aligncenter size-full"')),
               bg="sand", pad="var:preset|spacing|50")

pattern("pillars", "Mission, vision and values", "Three sand cards with an icon each.",
        group(cols([pillar("Mission", "To create a community in Vancouver that puts fitness at the forefront.", "icon-football.webp"),
                    pillar("Vision", "To build a club and community away from home while promoting Gaelic games.", "icon-jersey.webp"),
                    pillar("Values", "To play with integrity and good sportsmanship. To be inclusive, for any race, gender, sexuality, nationality or ability.", "icon-group.webp")],
                   cls="fvg-pillars", gap="var:preset|spacing|40"),
              pad=("60", "40"), cls="fvg-reveal"))


def story(eyebrow, title, text, image, alt, image_first, btn=None):
    words = j(p(eyebrow, cls="fvg-eyebrow"), h(2, title, extra={"textColor": "slate"}), p(text), *( [button(*btn)] if btn else []))
    tcol = col(words, valign="center")
    icol = col(img(image, alt), valign="center", cls="fvg-story__media")
    return cols([icol, tcol] if image_first else [tcol, icol], cls="fvg-story")


S_ABOUT = ("Fraser Valley", "About the club",
           "Both women’s and men’s teams typically train March to August. Vancouver GAA arrange a spring and a summer league, "
           "where there are multiple matches against the other Vancouver clubs. Training is typically based in Kitsilano, and matches usually in Burnaby Lakes.",
           "womens-team-san-diego.webp", "The Fraser Valley Gaels women’s team celebrating a win in San Diego")
S_SOCIAL = ("Family and community", "Football and social",
            "We have players from all over the world. Our social events are second to none, and you can always rely on the team "
            "to help you out when you need. Some of our players have found a home away from home here.",
            "mens-team-huddle.webp", "The Fraser Valley Gaels men’s team in a huddle on the pitch")
S_RECRUIT = ("Women’s and men’s", "Recruiting new players",
             "Whether you have years of experience and want to keep developing your football skills, or no experience and just want "
             "to try something new, the Valley is the team for you. We are more than a football team, we are a community. "
             "Please reach out to us to see if we are currently accepting new members.",
             "jerseys.webp", "Fraser Valley Gaels jerseys laid out on the grass beside a football")

pattern("stories", "Club story rows", "Three alternating rows of photo and text, the last with a button.",
        group(j(story(*S_ABOUT, True), story(*S_SOCIAL, False), story(*S_RECRUIT, True, ("Join the team", "/contact-us/"))),
              pad=("50", "60"), cls="fvg-reveal", layout={"type": "constrained"},
              ).replace('"style":{"spacing"', '"style":{"spacing"'))

pattern("story-image-left", "Photo and text row", "One row: photo on the left, eyebrow, heading and text on the right.",
        group(story(*S_ABOUT, True), pad=("50", "50"), cls="fvg-reveal"))

SPONSOR_LINK = "mailto:info@fraservalleygaels.com?subject=Sponsorship"
pattern("sponsors", "Our sponsors", "Sponsor logos on white tiles, plus an open spot that invites new sponsors.",
        group(j(h(2, "Our sponsors", "center"),
                p("We would like to thank all our sponsors for helping us continue the great work we do in Fraser Valley.", "center"),
                '<!-- wp:group {"align":"wide","className":"fvg-logos","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->\n<div class="wp-block-group alignwide fvg-logos">'
                + j(img("sponsor-cls.webp", "Construction Labour Solutions", "is-style-logo-tile", {"linkDestination": "custom", "href": "https://constructionlaboursolutions.com/"})
                    .replace('<img ', '<a href="https://constructionlaboursolutions.com/"><img ').replace('/></figure>', '/></a></figure>'),
                    img("sponsor-dublin-calling.webp", "Dublin Calling Vancouver", "is-style-logo-tile", {"linkDestination": "custom", "href": "https://www.dublincalling.com/vancouver/home"})
                    .replace('<img ', '<a href="https://www.dublincalling.com/vancouver/home"><img ').replace('/></figure>', '/></a></figure>'),
                    p(f'<a href="{SPONSOR_LINK}">This could be <strong>you</strong> <em>Become a sponsor</em></a>', cls="fvg-logo-spot"))
                + "</div>\n<!-- /wp:group -->",
                button("Become a sponsor", SPONSOR_LINK, "center")),
              bg="sand", pad=("60", "60"), cls="fvg-reveal"))

# Oldest year first. Each year: (year, [(team, caption, image, alt), ...]).
HIST = [
    ("2014", [
        ("Western Canadian Championship", "Wearing the Ukrainian jerseys.", "history-2014-western-canadian-championship.webp", "The Fraser Valley men’s team in Ukrainian jerseys at the 2014 Western Canadian Championship"),
    ]),
    ("2015", [
        ("Men’s team", "", "history-2015-mens-team.webp", "The Fraser Valley men’s team in 2015"),
    ]),
    ("2017", [
        ("Women’s team", "The first ever women’s team for Fraser Valley, and the second in the whole of Vancouver.", "history-2017-womens-team.webp", "The first Fraser Valley women’s team, 2017"),
    ]),
    ("2019", [
        ("Men’s championship team", "", "history-2019-mens-championship.webp", "The 2019 men’s championship team"),
        ("Women’s championship team", "", "history-2019-womens-championship.webp", "The 2019 women’s championship team"),
    ]),
    ("2021", [
        ("Women’s championship team", "", "history-2021-womens-championship.webp", "The 2021 women’s championship team"),
        ("Men’s spring league team", "", "history-2021-mens-spring-league.webp", "The 2021 men’s spring league team"),
    ]),
    ("2022", [
        ("Men’s championship team", "", "history-2022-mens-championship.webp", "The 2022 men’s championship team"),
        ("Women’s spring league team", "", "history-2022-womens-spring-league.webp", "The 2022 women’s spring league team"),
        ("Men’s spring league team", "", "history-2022-mens-spring-league.webp", "The 2022 men’s spring league team"),
    ]),
    ("2023", [
        ("Women’s championship team", "", "history-2023-womens-championship.webp", "The 2023 women’s championship team"),
        ("Men’s championship team", "", "history-2023-mens-championship.webp", "The 2023 men’s championship team"),
    ]),
    ("2024", [
        ("Men’s intermediate team", "Championship winning team. A tough game that went into extra time against St. Finnians.", "history-2024-mens-intermediate.webp", "The 2024 men’s intermediate championship winning team"),
        ("Men’s junior team", "Championship winning team. The first of two wins for 2024 finals day.", "history-2024-mens-junior.webp", "The 2024 men’s junior championship winning team"),
    ]),
]


def plain(inner, cls, name, allowed=None):
    return group(inner, pad=None, cls=cls, align=None, lock=False, name=name, allowed=allowed, layout={"type": "default"}, tag="div")


def team(y, t, cap, f, alt):
    # Click a photo to see it full screen, so people can find themselves.
    label = [h(3, t)] + ([p(cap)] if cap else [])
    return plain(j(img(f, alt, extra={"lightbox": {"enabled": True}}), plain(j(*label), "fvg-team__label", "Caption")),
                 "fvg-team", f"{y} {t}")


def year(y, teams):
    return plain(j(h(2, y), *[team(y, *t) for t in teams]), "fvg-year", y)


HIST_INTRO = ("Thank you to all the past and present members of Fraser Valley. You made this club what it is, and every year it continues to grow. "
              "As a player-run club, everyone volunteers their time to make it possible for us all to have this community. "
              "Helping promote Gaelic football around Vancouver keeps the sport alive. Look back at the progress we have made over the years below.")
COLLAGE_ALT = ("Black and white collage of Fraser Valley Gaels players: women’s and men’s players smiling, a team cheering, "
              "a huddle, the 2014 team, and a player with a football")
# The collage is hidden for now (#42). Take out hidden=True to bring it back.
pattern("history-intro", "History intro", "Page heading, thank-you text and a photo collage with a big word across it, for the history page.",
        group(j(h(1, "The people of the Valley", "center"), divider(), p(HIST_INTRO, "center"),
                group(j(img("history-collage-desktop.webp", COLLAGE_ALT, "fvg-collage__art"),
                        p("History", cls="fvg-collage__word"),
                        p("<strong>2014</strong> Men’s team founded", cls="fvg-collage__year is-first"),
                        p("<strong>2017</strong> Women’s team founded", cls="fvg-collage__year is-second")),
                      pad=None, cls="fvg-collage", align="wide", lock=False, name="History collage", layout={"type": "default"}, tag="div", hidden=True)), bg="sand", pad=("50", "50"), cls="fvg-history-top"))
pattern("history-timeline", "Team timeline", "Every team photo on one long timeline, oldest first, with big years down the middle and photos on both sides.",
        group(plain(j(*[year(*x) for x in HIST]), "fvg-timeline__years", "Years"),
              bg="sand", pad=("40", "0"), cls="fvg-timeline", label="Our teams through the years", layout={"type": "default"}))
pattern("history-share", "Share a memory", "The end of the timeline: the crest, and a button to send the club old photos and stories.",
        group(j(img("crest.webp", "", "fvg-share__crest"), h(2, "Were you part of it?", "center"),
                p("If you have a photo or a story from your time with the Valley, we would love to see it.", "center"),
                button("Share a memory", "mailto:info@fraservalleygaels.com?subject=A%20memory%20for%20the%20history%20page", "center")),
              bg="sand", pad=("0", "60"), cls="fvg-share"))

# One card per person: (name, role, photo, alt). No photo yet means the blank avatar, with empty alt because the name sits right under it.
AVATAR = ("committee-blank-avatar.webp", "")
COMMITTEE = [
    ("Ciara Breslin", "Chairperson", *AVATAR),
    ("Killian Nolan", "Vice Chairperson", "committee-killian-nolan.webp", "Killian Nolan in a cap and black top beside the pitch"),
    ("Fiona Keegan", "Secretary", *AVATAR),
    ("James O’Leannachain", "Registrar", *AVATAR),
    ("Rebecca Campbell", "Treasurer", *AVATAR),
    ("Eoin Long", "Club Development Officer", *AVATAR),
    ("Aoibheann Crawley", "PRO", *AVATAR),
    ("Ross McCarthy", "Sponsorship Officer", *AVATAR),
    ("Casey O’Gorman", "Events Officer", *AVATAR),
    ("Saoirse O’Rourke", "Events Officer", *AVATAR),
    ("Cathal Brennan", "Van GAA and Canada GAA Rep", *AVATAR),
    ("Aaron Farrell", "Facilities Manager", *AVATAR),
    ("Ceili Hoey", "Competitions Coordinator and Ladies Rep", *AVATAR),
    ("Aidan Woods", "Committee Member", *AVATAR),
    ("Eimear Fearon", "Ladies Rep", *AVATAR),
    ("Amy Kelly", "Ladies Rep", *AVATAR),
    ("Eoin Byrne", "Mens Rep", *AVATAR),
    ("Dylan Nugent", "Mens Rep", *AVATAR),
]


def person(name, role, photo, alt):
    return group(j(img(photo, alt, extra={"metadata": {"name": "Photo"}}), h(2, name, extra={"metadata": {"name": "Name"}}),
                   p(role, cls="fvg-card__role", name="Role")),
                 pad=None, cls="fvg-card", align=None, lock=False, name="Committee member",
                 allowed=["core/image", "core/heading"],  # No paragraphs, so pressing Enter in a name can't add stray text.
                 layout={"type": "default"}, tag="div")


COM_INTRO = ("If you are looking for information about this Vancouver-based club, such as training, Gaelic football matches or social events, "
             "please contact any of the members on the committee. Here you can see who does what. A big thank you to all committee members: "
             "we know you volunteer your time and we greatly appreciate everything you all do! To all the other players, please let us know "
             "if you would like to join the committee for 2027.")
pattern("committee-intro", "Committee intro", "Page heading and intro for the committee page.",
        group(j(h(1, "Introducing our 2026 committee", "center"), divider(), p(COM_INTRO, "center")), bg="sand", pad=("50", "50"), cls="fvg-reveal"))
pattern("committee-cards", "Committee photo cards", "A card for each committee member: photo on top, name and role underneath, like the original site.",
        group(group(j(*[person(*x) for x in COMMITTEE]), pad=None, cls="fvg-cards fvg-reveal", align=None, lock=False, name="Cards",
                    layout={"type": "default"}, tag="div"),
              pad=("60", "60"), label="Committee members", layout={"type": "constrained", "contentSize": "1160px"}))

MAPS = "https://www.google.com/maps/search/?api=1&amp;query=Prince+of+Wales+Park+Vancouver+BC"


def shortcode(code):
    return f"<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->"


CONTACT_P = ("Questions about joining, training or sponsoring the club? Check the <a href=\"#faqs\">FAQs below</a> for a quick answer. "
             "If you can’t find an answer to your question, fill in the form.")

pattern("contact-intro", "Contact intro", "The contact page heading, divider and a short welcome on sand.",
        group(j(h(1, "Contact the Fraser Valley Gaels team", "center"), divider(), p(CONTACT_P, "center")),
              bg="sand", pad=("50", "50"), cls="fvg-reveal"))


MAP_CREDIT = "© " + new_tab("https://www.openstreetmap.org/copyright", "OpenStreetMap contributors")


def socials():
    return ('<!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","openInNewTab":true,"showLabels":true,"className":"is-style-logos-only fvg-contact__social"} -->\n'
            '<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only fvg-contact__social">'
            '<!-- wp:social-link {"url":"https://www.facebook.com/FraserValleyG","service":"facebook","label":"Facebook"} /-->\n\n'
            '<!-- wp:social-link {"url":"https://www.instagram.com/fraservalleygaels/","service":"instagram","label":"Instagram"} /--></ul>\n'
            '<!-- /wp:social-links -->')


pattern("contact", "Get in touch", "The club's contact details on blue, beside the email form on a map of the training pitch.",
        group(group(j(group(j(h(2, "Contact details", extra={"textColor": "white"}),
                              p("Send us a message via the contact form and one of our committee members will get back to you as soon as possible."),
                              h(3, "Email directly", extra={"textColor": "white"}),
                              ul([('<a href="mailto:info@fraservalleygaels.com">info@fraservalleygaels.com</a>', "is-email")], "fvg-contact__details"),
                              h(3, "Location of training", extra={"textColor": "white"}),
                              ul([(f'Prince of Wales football pitch, Kitsilano, Vancouver<br>{new_tab(MAPS, "Get directions")}', "is-place")], "fvg-contact__details"),
                              socials()),
                            bg="blue", text="white", pad=None, cls="fvg-contact__panel", align=None, lock=False, layout={"type": "default"}, tag="div"),
                      group(j(shortcode("[fvg_contact_form]"), p(MAP_CREDIT, cls="fvg-contact__credit")),
                            pad=None, cls="fvg-contact__map", align=None, lock=False, layout={"type": "default"}, tag="div")),
                    pad=None, cls="fvg-contact__card", align=None, lock=False, layout={"type": "default"}, tag="div"),
              bg="sand", pad=("0", "60"), cls="fvg-contact", layout={"type": "constrained", "contentSize": "1160px"}))
FACEBOOK = new_tab("https://www.facebook.com/FraserValleyG", "Facebook")
INSTAGRAM = new_tab("https://www.instagram.com/fraservalleygaels/", "Instagram")
FAQS = [
    ("Do I need experience to join?",
     "No. Whether you have played for years or have never tried Gaelic football, you are welcome. Send us a message to see if we are currently accepting new members."),
    ("Where do you train?",
     f'The men’s and women’s teams both train at the Prince of Wales football pitch in Kitsilano, Vancouver. Follow us on {FACEBOOK} or {INSTAGRAM} for real-time updates.'),
    ("When does the season run?",
     "We usually train from March to August. Vancouver GAA runs a spring and a summer league, with matches usually at Burnaby Lakes."),
    ("Do you have men’s and women’s teams?",
     "Yes. Our men’s team was founded in 2014 and our women’s team in 2017."),
    ("Is there a social side to the club?",
     f'Yes. We have many events on and off the pitch. Follow us on {FACEBOOK} or {INSTAGRAM} to hear about them.'),
    ("How can my business sponsor the club?",
     "Send us a message using the form above and someone from the committee will get back to you."),
]
pattern("faqs", "Frequently asked questions", "Questions that open to show the answer. The first one starts open.",
        group(j(h(2, "Frequently asked questions", "center", anchor="faqs"),
                p("Quick answers about joining, training and supporting the club.", "center"),
                group(j(*[details(q, a, i == 0) for i, (q, a) in enumerate(FAQS)]), pad=None, cls="fvg-faqs", align=None, lock=False,
                      name="Questions", layout={"type": "default"}, tag="div")),
              pad=("60", "60"), cls="fvg-reveal", layout={"type": "constrained", "contentSize": "860px"}))

# ---------- Design system page ----------
# Mirrors the "Fraser Valley Gaels design system" and the values in theme.json, so anyone can check the rules on the site itself.
SWATCHES = [
    ("blue", "Club blue", "#094D8B", "Headings, links, buttons, header bar, honours strip. 8.6:1 on white, 7.9:1 on sand."),
    ("blue-dark", "Deep blue", "#06345E", "Button hover. White text on it is 12.6:1. Never use as text on club blue (1.5:1)."),
    ("sand", "Sand", "#F6F5F2", "The quiet second background: intros, header band and sponsor sections."),
    ("white", "White", "#FFFFFF", "Main background, and text on blue and night."),
    ("ink", "Ink", "#29292B", "Body text. 14.5:1 on white, 13.3:1 on sand."),
    ("slate", "Slate", "#4A4A50", "Story headings and captions. 8.8:1 on white, 8.1:1 on sand."),
    ("rule", "Rule grey", "#CACACA", "Decorative lines only, such as sponsor tile borders. 1.6:1 on white, so never for text or form borders."),
    ("night", "Night", "#040707", "Copyright bar only. White text on it is 20.2:1."),
]


def swatch(slug, name, hexv, use):
    return (f"<strong>{name}</strong><code>{hexv}</code> <span>{use}</span>", f"fvg-swatch is-{slug}")


TYPE = [
    ("Page heading", "xx-large", "The people of the Valley"),
    ("Section heading", "x-large", "Our sponsors"),
    ("Large", "large", "Mission"),
    ("Body", "medium", "We are more than a football team, we are a community."),
    ("Small", "small", "Training is typically based in Kitsilano."),
]


def type_row(label, size, sample):
    return j(p(label, cls="fvg-eyebrow"), p(sample, cls="fvg-type-sample", size=size))


SPACE = [("XS", "0.5rem"), ("S", "1rem"), ("M", "1.5–2rem"), ("L", "2–3.75rem"), ("XL", "3–6.25rem"), ("XXL", "4–7.5rem")]
SECTIONS = [
    ("Page intro with headline", "Big heading, short blue divider and centred text on sand."),
    ("Honours strip", "A row of titles, each with its competition’s round logo above the year, team and level. Over a photo, the club blue behind them fades into it."),
    ("Full-width banner photo", "Edge-to-edge photo that settles in with a slight zoom."),
    ("Mission, vision and values", "Three sand cards with an icon each. Any icon uploaded is trimmed and sized to match the others."),
    ("Photo and text rows (50/50)", "4:3 photo on a blue panel that bleeds off the page edge, beside an eyebrow, heading and text."),
    ("Our sponsors", "Grey logos on white tiles that turn to colour on hover, and a “This could be you” box that fills with club blue on hover and links to becoming a sponsor."),
    ("History collage", "Black and white photos of club members with club blue accents, running off both edges of the screen, behind big sand lettering."),
    ("Team timeline", "Every team photo on a centre line, oldest first. Big blue years in the middle, with that year’s photos left and right below. Each photo is a white polaroid with the team’s name handwritten (Caveat) on the bottom strip. That font is only for the polaroids. Each year slows down in the middle of the screen: its photos start in colour, then grey sweeps up them as you scroll and the year shrinks into the distance, like the team walking away, and the next year arrives."),
    ("Share a memory", "The crest at the end of the timeline, and a button to send the club old photos."),
    ("Committee photo cards", "One card per person: photo on top, name and role on a blue panel underneath. Four across on desktop, two on phones."),
    ("Get in touch", "The contact details on blue, beside a short email form in a white box on a map of the training pitch."),
    ("Frequently asked questions", "Sand bars that open to show the answer. The open question turns club blue."),
]
MOTION = [
    ("Quick, 0.2 seconds", "Hovers and buttons."),
    ("Medium, 0.3 seconds", "Menus, questions, moving between pages, and hovers that slide or fill."),
    ("Slow, 0.6 seconds", "Words and groups arriving. Things side by side start 0.07 seconds apart."),
    ("With the scroll", "Photos, the history collage and the line down the timeline move only when you do."),
]
DS_INTRO = ("The colours, type, spacing and building blocks behind fraservalleygaels.com. "
            "Use this page to check a new section looks like the rest of the club’s site. Every text colour pair here meets WCAG 2.2 AA.")

pattern("page-design-system", "Design system page", "Colours, type, spacing, buttons and sections of the club site, on one page.",
        j(group(j(h(1, "Design system", "center"), divider(), p(DS_INTRO, "center")), bg="sand", pad=("50", "50")),
          group(j(p("Foundations", cls="fvg-eyebrow"), h(2, "Colour", extra={"textColor": "slate"}),
                  p("Club blue is the club. Sand is the quiet second ground. There is one light theme and no dark mode."),
                  ul([swatch(*x) for x in SWATCHES], "fvg-swatches")),
                pad=("60", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Foundations", cls="fvg-eyebrow"), h(2, "Type", extra={"textColor": "slate"}),
                  p("One family, Roboto Condensed, served from the site in two weights: regular and bold. Headings are bold and blue. Labels are uppercase and tracked wide."),
                  *[type_row(*x) for x in TYPE]),
                pad=("40", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Foundations", cls="fvg-eyebrow"), h(2, "Spacing and shape", extra={"textColor": "slate"}),
                  p("Spacing grows with the screen. Photos and panels have square corners. Anything you press, plus the header bar and logo badges, is a pill. Form fields are the one exception: 12px corners and a faint inner shadow. Nothing else has a shadow, and there are no gradients."),
                  ul([(f"<strong>{n}</strong>{v}", "fvg-space") for n, v in SPACE], "fvg-spaces")),
                pad=("40", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Foundations", cls="fvg-eyebrow"), h(2, "Motion", extra={"textColor": "slate"}),
                  p("Photos follow your scroll, words arrive once and stay, and the menu comes back when you scroll up. Nothing bounces, loops or flashes."),
                  ul([f"<strong>{n}</strong>{d}" for n, d in MOTION], "fvg-roles")),
                pad=("40", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Components", cls="fvg-eyebrow"), h(2, "Buttons, labels and dividers", extra={"textColor": "slate"}),
                  p("Buttons are short and start with a verb. The eyebrow label sits above a heading, and the short blue divider sits under a page heading."),
                  button("Join the team", "/contact-us/"),
                  p("Eyebrow label", cls="fvg-eyebrow"), divider(),
                  p("Focus: every link, button and field shows a 3px blue outline (white on blue or night backgrounds) when you move to it with the keyboard.")),
                bg="sand", pad=("50", "50"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Components", cls="fvg-eyebrow"), h(2, "Form fields", extra={"textColor": "slate"}),
                  p("The contact form’s fields, always on white. Each is a sand box with 12px corners, a faint inner shadow and a grey line along the top that keeps it 3:1 against the sand. The label sits inside the box in bold club blue, and what you type is Arial so it’s easy to read."),
                  ul([("<strong>Resting</strong>Sand box, grey top line", "fvg-form__field"),
                      ("<strong>Typing</strong>2px club blue outline", "fvg-form__field is-focus"),
                      ("<strong>Needs fixing</strong>2px red line, with a message underneath", "fvg-form__field is-error")], "fvg-field-samples")),
                pad=("60", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Building blocks", cls="fvg-eyebrow"), h(2, "Sections", extra={"textColor": "slate"}),
                  p("Every page is built from these locked sections. In the editor, find them under Patterns, Fraser Valley sections. Words and photos can change; the layout can’t break."),
                  ul([f"<strong>{n}</strong>{d}" for n, d in SECTIONS], "fvg-roles")),
                pad=("60", "40"), layout={"type": "constrained", "contentSize": "1160px"}),
          group(j(p("Writing", cls="fvg-eyebrow"), h(2, "Voice and accessibility", extra={"textColor": "slate"}),
                  ul(["Friendly, direct, community first. Always say both teams: women’s and men’s.",
                      "Sentence case for headings. Curly apostrophes, and the middle dot · as a separator.",
                      "No exclamation marks, emoji or hype words.",
                      "Every photo gets alt text that says what is in it.",
                      "Text meets WCAG 2.2 AA: at least 4.5:1, or 3:1 for large text. Form borders and other controls are at least 3:1.",
                      "Motion is gentle, and switches off for anyone who prefers less motion."])),
                pad=("40", "60"), layout={"type": "constrained", "contentSize": "1160px"})),
        ("fvg-pages",), " * Block Types: core/post-content\n * Post Types: page\n * Template Types: page\n")

# ---------- Page patterns ----------
def ref(slug):
    return f'<!-- wp:pattern {{"slug":"fvg/{slug}"}} /-->'


PAGE_HDR = " * Block Types: core/post-content\n * Post Types: page\n * Template Types: front-page, page\n"
pattern("page-home", "Home page", "The full home page: intro, honours strip, banner, mission, stories and sponsors.",
        j(*[ref(s) for s in ["intro", "honours-strip", "banner", "pillars", "stories", "sponsors"]]), ("fvg-pages",), PAGE_HDR)
pattern("page-history", "History page", "Photo collage, the timeline of teams and an invitation to share memories.",
        j(ref("history-intro"), ref("history-timeline"), ref("history-share")), ("fvg-pages",), PAGE_HDR)
pattern("page-committee", "Committee page", "Committee intro and a photo card for each member.",
        j(ref("committee-intro"), ref("committee-cards")), ("fvg-pages",), PAGE_HDR)
pattern("page-contact", "Contact page", "Contact intro, contact details, email form over the map, and common questions.",
        j(ref("contact-intro"), ref("contact"), ref("faqs")), ("fvg-pages",), PAGE_HDR)

os.makedirs(OUT, exist_ok=True)
for f in os.listdir(OUT):
    if f.endswith(".php"):
        os.remove(os.path.join(OUT, f))
for slug, (title, desc, body, cats, extra) in PAT.items():
    head = (f"<?php\n/**\n * Title: {title}\n * Slug: fvg/{slug}\n * Categories: {', '.join(cats)}\n * Description: {desc}\n"
            f"{extra} * Viewport Width: 1400\n */\n\ndefined( 'ABSPATH' ) || exit;\n?>\n")
    body = lock_down(body, title if "fvg-sections" in cats else None)
    with open(os.path.join(OUT, f"{slug}.php"), "w") as fh:
        fh.write(head + body + "\n")
print(len(PAT), "patterns written")
