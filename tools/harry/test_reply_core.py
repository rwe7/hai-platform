import json
import unittest
from reply_core import DOCUMENTS, Rejected, generate_draft

DOCS = {k:"Public synthetic document: " + k for k in DOCUMENTS}
DOCS["open-topics"] = "## OT-001 — Example existing topic"
SUBJECT = "[HAI-Platform] Example"

def response(kind="question", reply="Harry here. This is a draft.", sources=None, topic=None):
    return json.dumps({"classification":kind, "reply":reply,
                       "sources":sources or [], "topic":topic})

def run(raw, subject=SUBJECT, body="Synthetic question", docs=DOCS):
    return generate_draft(subject, body, docs, lambda system, request: raw)

class CoreTests(unittest.TestCase):
    def test_scoped_question(self):
        d = run(response(sources=["registration"]))
        self.assertIn("project/registration.html", d.render())
        self.assertIsNone(d.topic_candidate)

    def test_dutch_refusal(self):
        d = run(response("off_topic","Sorry, ik beantwoord alleen vragen over het project."))
        self.assertEqual(d.classification, "off_topic")
        self.assertNotIn("https:",d.render())

    def test_candidate_existing(self):
        candidate = {"title":"Improve event navigation","summary":"A clearer navigation would help.",
                     "next_step":"Review with participants.","existing_id":"OT-001"}
        d = run(response("suggestion","Vielen Dank für den Vorschlag.",["open-topics"],candidate))
        self.assertEqual(d.topic_candidate["existing_id"],"OT-001")

    def test_substantive_feedback_requires_candidate(self):
        for body in ("The menu is difficult to find.", "The layout is easy to understand.",
                     "The price breakdown is missing.", "What happens if I cancel?"):
            with self.subTest(body=body), self.assertRaises(Rejected):
                run(response("suggestion", "Thank you for the feedback."), body=body)

    def test_unknown_topic(self):
        candidate = {"title":"Idea","summary":"A proposed idea.","next_step":"Review.","existing_id":"OT-999"}
        with self.assertRaises(Rejected):
            run(response("suggestion","Thanks.",[],candidate))

    def test_foreign_source(self):
        with self.assertRaises(Rejected):
            run(response(sources=["private-chat"]))

    def test_private_email(self):
        with self.assertRaises(Rejected):
            run(response(reply="Contact someone@example.org."))

    def test_arbitrary_url(self):
        with self.assertRaises(Rejected):
            run(response(reply="Please visit https://example.org."))

    def test_reject_nonproject_before_model(self):
        with self.assertRaises(Rejected):
            generate_draft("Unrelated","Test",DOCS,lambda *_: self.fail("Model was called"))

    def test_reject_extra_document(self):
        with self.assertRaises(Rejected):
            run(response(), docs={**DOCS, "private":"not allowed"})

    def test_reject_topic_on_refusal(self):
        with self.assertRaises(Rejected):
            run(response("off_topic","No.",["vision"]))

    def test_reject_invalid_json(self):
        with self.assertRaises(Rejected):
            run("unstructured reply")

    def test_no_actions_in_schema(self):
        obj=json.loads(response())
        obj["send_email"]=True
        with self.assertRaises(Rejected):
            run(json.dumps(obj))

    def test_no_implicit_attribution(self):
        topic={"title":"Idea","summary":"New suggestion.","next_step":"Review.","existing_id":None,"name":"Example"}
        with self.assertRaises(Rejected):
            run(response("suggestion","Thanks.",[],topic))

if __name__ == "__main__":
    unittest.main()
