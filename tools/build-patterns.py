#!/usr/bin/env python3
"""Generates the theme's block patterns (wp-content/themes/fvg/patterns/*.php).

Patterns are written as PHP so images can point at the theme folder.
Every section is a Group with templateLock "contentOnly": volunteers can
change words and pictures, but can't break the layout.

Run: python3 tools/build-patterns.py
"""
import json
import os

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


def h(level, text, align=None, extra=None):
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
    return f"<!-- wp:heading{attrs(a)} -->\n<h{level} class=\"{' '.join(cls)}\">{text}</h{level}>\n<!-- /wp:heading -->"


def p(text, align=None, cls=None, size=None):
    a, c = {}, []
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


def group(inner, bg=None, text=None, pad=("50", "50"), cls=None, align="full", lock=True, layout=None, tag="section", label=None):
    a = {"tagName": tag} if tag != "div" else {}
    if lock:
        a["templateLock"] = "contentOnly"
    if align:
        a["align"] = align
    if cls:
        a["className"] = cls
    if label:
        a["ariaLabel"] = label
    style = {}
    if pad:
        style = {"spacing": {"padding": {"top": f"var:preset|spacing|{pad[0]}", "bottom": f"var:preset|spacing|{pad[1]}"}}}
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
    st = f' style="padding-top:var(--wp--preset--spacing--{pad[0]});padding-bottom:var(--wp--preset--spacing--{pad[1]})"' if pad else ""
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


def j(*parts):
    return "\n\n".join(parts)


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

pattern("honours-strip", "Honours strip", "A blue strip of recent titles, sitting on top of the banner photo.",
        group(ul([("<em>2026 · Women’s Junior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2025 · Men’s Senior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Men’s Intermediate</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Men’s Junior</em>Vancouver Championship", "has-award-logo award-vancouver-championship"),
                  ("<em>2024 · Women’s Junior</em>Canadian Championship", "has-award-logo award-canadian-championship"),
                  ("<em>2024 · Women’s Junior</em>West Coast Sevens", "has-award-logo award-west-coast-sevens")]),
              bg="blue", text="white", pad=("40", "40"), cls="fvg-honours", label="Club honours",
              layout={"type": "constrained", "contentSize": "1160px"}))

pattern("banner", "Full-width banner photo", "A full-width photo with a gentle settle-in motion.",
        group(img("team-trophies.webp", "Two Fraser Valley Gaels players holding championship trophies"),
              pad=None, cls="fvg-banner", layout={"type": "default"}, tag="div"))

def pillar(title, text, icon):
    return col(j(h(2, title, "center", {"fontSize": "large"}), divider(), p(text, "center"),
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

pattern("sponsors", "Our sponsors", "Sponsor logos on white tiles; colour comes back on hover.",
        group(j(h(2, "Our sponsors", "center"),
                p("We would like to thank all our sponsors for helping us continue the great work we do in Fraser Valley.", "center"),
                '<!-- wp:group {"className":"fvg-logos","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->\n<div class="wp-block-group fvg-logos">'
                + j(img("sponsor-cls.webp", "Construction Labour Solutions", "is-style-logo-tile", {"linkDestination": "custom", "href": "https://constructionlaboursolutions.com/"})
                    .replace('<img ', '<a href="https://constructionlaboursolutions.com/"><img ').replace('/></figure>', '/></a></figure>'),
                    img("sponsor-dublin-calling.webp", "Dublin Calling Vancouver", "is-style-logo-tile", {"linkDestination": "custom", "href": "https://www.dublincalling.com/vancouver/home"})
                    .replace('<img ', '<a href="https://www.dublincalling.com/vancouver/home"><img ').replace('/></figure>', '/></a></figure>'))
                + "</div>\n<!-- /wp:group -->",
                button("Become a sponsor", "mailto:info@fraservalleygaels.com?subject=Sponsorship", "center")),
              bg="sand", pad=("60", "60"), cls="fvg-reveal"))

HIST = [
    ("2014", "Western Canadian Championship", "history-2014-western-canadian-championship.webp", "The Fraser Valley men’s team in 2014"),
    ("2015", "Men’s team", "history-2015-mens-team.webp", "The Fraser Valley men’s team in 2015"),
    ("2017", "Women’s team", "history-2017-womens-team.webp", "The first Fraser Valley women’s team, 2017"),
    ("2019", "Men’s championship team", "history-2019-mens-championship.webp", "The 2019 men’s championship team"),
    ("2019", "Women’s championship team", "history-2019-womens-championship.webp", "The 2019 women’s championship team"),
    ("2021", "Women’s championship team", "history-2021-womens-championship.webp", "The 2021 women’s championship team"),
    ("2021", "Men’s spring league team", "history-2021-mens-spring-league.webp", "The 2021 men’s spring league team"),
    ("2022", "Women’s spring league team", "history-2022-womens-spring-league.webp", "The 2022 women’s spring league team"),
]


def hcard(y, t, f, alt):
    return col(j(img(f, alt), p(y, cls="fvg-year"), h(2, t, extra={"fontSize": "large"})))


rows = [cols([hcard(*x) for x in HIST[i:i + 4]], cls="fvg-timeline", gap="var:preset|spacing|40") for i in range(0, len(HIST), 4)]
HIST_INTRO = ("Thank you to all the past and present members of Fraser Valley. You made this club what it is, and every year it continues to grow. "
              "As a player-run club, everyone volunteers their time to make it possible for us all to have this community. "
              "Helping promote Gaelic football around Vancouver keeps the sport alive. Look back at the progress we have made over the years below.")
pattern("history-intro", "History intro", "Page heading and thank-you text for the history page.",
        group(j(h(1, "Established in 2014", "center"), divider(), p(HIST_INTRO, "center")), bg="sand", pad=("50", "50"), cls="fvg-reveal"))
pattern("history-timeline", "Team photo timeline", "A grid of team photos with the year and team name under each.",
        group(j(*rows), pad=("50", "60"), cls="fvg-reveal"))

ROLES = [("Chairperson", "Ciara Breslin"), ("Vice Chairperson", "Killian Nolan"), ("Secretary", "Fiona Keegan"),
         ("Registrar", "James O’Leannachain"), ("Treasurer", "Rebecca Campbell"), ("Club Development Officer", "Eoin Long"),
         ("PRO", "Aoibheann Crawley"), ("Sponsorship Officer", "Ross McCarthy"), ("Events Officers", "Casey O’Gorman and Saoirse O’Rourke"),
         ("Van GAA and Canada GAA Rep", "Cathal Brennan"), ("Facilities Manager", "Aaron Farrell"), ("Competitions Coordinator", "Ceili Hoey"),
         ("Committee Member", "Aidan Woods"), ("Ladies Reps", "Eimear Fearon, Ceili Hoey and Amy Kelly"), ("Mens Reps", "Eoin Byrne and Dylan Nugent")]
COM_INTRO = ("If you are looking for information about this Vancouver-based club, such as training, Gaelic football matches or social events, "
             "please contact any of the members on the committee. Here you can see who does what. A big thank you to all committee members: "
             "we know you volunteer your time and we greatly appreciate everything you all do! To all the other players, please let us know "
             "if you would like to join the committee for 2027.")
pattern("committee-intro", "Committee intro", "Page heading and intro for the committee page.",
        group(j(h(1, "Introducing our 2026 committee", "center"), divider(), p(COM_INTRO, "center")), bg="sand", pad=("50", "50"), cls="fvg-reveal"))
pattern("committee-roles", "Committee roles", "Every role and who holds it, as a grid of cards.",
        group(ul([f"<strong>{r}</strong>{n}" for r, n in ROLES], "fvg-roles"), pad=("50", "60"),
              layout={"type": "constrained", "contentSize": "1160px"}, cls="fvg-reveal"))

MAPS = "https://www.google.com/maps/search/?api=1&amp;query=Prince+of+Wales+Park+Vancouver+BC"
pattern("contact", "Get in touch", "Contact heading, email button, socials and where we train.",
        group(j(h(1, "Get in touch", "center"), divider(),
                p("Moving to Vancouver, or looking to meet more people? Joining a Gaelic football club will help you find a community here. Email us and someone from the committee will get back to you.", "center"),
                button("Email info@fraservalleygaels.com", "mailto:info@fraservalleygaels.com", "center")),
              bg="sand", pad=("50", "50"), cls="fvg-reveal"))
pattern("training-location", "Where we train", "Training location with a link to directions (no heavy map scripts).",
        group(cols([col(j(p("Training ground", cls="fvg-eyebrow"), h(2, "Kitsilano", extra={"textColor": "slate"}),
                          p("The men’s and women’s teams both train in Kitsilano, Vancouver, at the Prince of Wales football pitch. Follow us on <a href=\"https://www.facebook.com/FraserValleyG\">Facebook</a> or <a href=\"https://www.instagram.com/fraservalleygaels/\">Instagram</a> for real-time updates."),
                          button("Get directions", MAPS)), valign="center"),
                    col(img("mens-team-huddle.webp", "Fraser Valley Gaels players huddled before training"), valign="center", cls="fvg-story__media")],
                   cls="fvg-story"),
              pad=("60", "60"), cls="fvg-reveal"))

# ---------- Page patterns ----------
def ref(slug):
    return f'<!-- wp:pattern {{"slug":"fvg/{slug}"}} /-->'


PAGE_HDR = " * Block Types: core/post-content\n * Post Types: page\n * Template Types: front-page, page\n"
pattern("page-home", "Home page", "The full home page: intro, honours strip, banner, mission, stories and sponsors.",
        j(*[ref(s) for s in ["intro", "honours-strip", "banner", "pillars", "stories", "sponsors"]]), ("fvg-pages",), PAGE_HDR)
pattern("page-history", "History page", "History intro and the team photo timeline.",
        j(ref("history-intro"), ref("history-timeline")), ("fvg-pages",), PAGE_HDR)
pattern("page-committee", "Committee page", "Committee intro and the role cards.",
        j(ref("committee-intro"), ref("committee-roles")), ("fvg-pages",), PAGE_HDR)
pattern("page-contact", "Contact page", "Get in touch and where we train.",
        j(ref("contact"), ref("training-location")), ("fvg-pages",), PAGE_HDR)

os.makedirs(OUT, exist_ok=True)
for f in os.listdir(OUT):
    if f.endswith(".php"):
        os.remove(os.path.join(OUT, f))
for slug, (title, desc, body, cats, extra) in PAT.items():
    head = (f"<?php\n/**\n * Title: {title}\n * Slug: fvg/{slug}\n * Categories: {', '.join(cats)}\n * Description: {desc}\n"
            f"{extra} * Viewport Width: 1400\n */\n\ndefined( 'ABSPATH' ) || exit;\n?>\n")
    with open(os.path.join(OUT, f"{slug}.php"), "w") as fh:
        fh.write(head + body + "\n")
print(len(PAT), "patterns written")
