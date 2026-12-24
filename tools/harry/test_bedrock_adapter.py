import unittest
from bedrock_adapter import draft_for_message
from reply_core import DOCUMENTS, Rejected

DOCS = {k:"Public synthetic document: " + k for k in DOCUMENTS}
SUBJECT = "[HAI-Platform] Test"
class Client:
    def __init__(self, outputs):
        self.outputs = iter(outputs)
        self.calls = []
    def converse(self, **kw):
        self.calls.append(kw)
        name = kw["toolConfig"]["toolChoice"]["tool"]["name"]
        return {"stopReason":"tool_use","output":{"message":{"content":[
            {"toolUse":{"name":name,"input":next(self.outputs)}}
        ]}}}

class AdapterTests(unittest.TestCase):
    def test_isolated_language_and_draft(self):
        client = Client([{"language":"nl"},{"classification":"question",
                    "reply":"Dit is een demo.\\nEr worden geen echte profielen opgeslagen.",
                    "sources":["faq"],"topic":None}])
        language, draft = draft_for_message(client,SUBJECT,"Kan ik me inschrijven?",DOCS)
        self.assertEqual(language,"nl")
        self.assertEqual(len(client.calls),2)
        self.assertNotIn("Public synthetic document",str(client.calls[0]))
        self.assertIn("ISO 639 code nl",str(client.calls[1]))
        self.assertIn("\n",draft.reply)
        self.assertNotIn("\\n",draft.reply)
        self.assertIn("faq.html",draft.render())
    def test_wrong_subject_no_model_call(self):
        client = Client([])
        with self.assertRaises(Rejected):
            draft_for_message(client,"Other","Private question",DOCS)
        self.assertEqual(client.calls,[])
    def test_unknown_language(self):
        client = Client([{"language":"und"}])
        with self.assertRaises(Rejected):
            draft_for_message(client,SUBJECT,"Ambiguous",DOCS)
        self.assertEqual(len(client.calls),1)
    def test_feedback_requires_candidate(self):
        client = Client([{"language":"en"},{"classification":"suggestion",
                          "reply":"Thank you.","sources":[],"topic":None}])
        with self.assertRaises(Rejected):
            draft_for_message(client,SUBJECT,"This menu is hard to find.",DOCS)
if __name__ == "__main__":
    unittest.main()
