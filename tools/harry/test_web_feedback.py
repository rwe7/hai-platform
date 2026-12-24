import json
import unittest
from reply_core import Draft
from web_feedback import handle, ORIGIN

def event(message="Can I reuse my profile?", ack=True, token="test"):
    return {"headers":{"authorization":"Bearer "+token,"origin":ORIGIN},
            "body":json.dumps({"message":message,"acknowledged":ack})}

class WebTests(unittest.TestCase):
    def setUp(self):
        self.claims=0
        self.calls=0
    def quota(self):
        self.claims+=1
        return True
    def draft(self,message):
        self.calls+=1
        return ("en",Draft("question","This is a demo.",("faq",),None))
    def run_event(self,e):
        return handle(e,lambda:"test",self.quota,self.draft)
    def test_valid(self):
        r=self.run_event(event())
        self.assertEqual(r["statusCode"],200)
        self.assertFalse(json.loads(r["body"])["published"])
        self.assertEqual((self.claims,self.calls),(1,1))
    def test_rejects_without_ai(self):
        cases=[(event(token="wrong"),401),(event(ack=False),400),
               (event(message="a"*2001),400),(event(message="mail me at a@example.org"),400),
               (event(message="password: xyz"),400)]
        for e,status in cases:
            self.assertEqual(self.run_event(e)["statusCode"],status)
        self.assertEqual((self.claims,self.calls),(0,0))
    def test_origin(self):
        e=event();e["headers"]["origin"]="https://example.org"
        self.assertEqual(self.run_event(e)["statusCode"],403)
        self.assertEqual(self.calls,0)
    def test_quota(self):
        r=handle(event(),lambda:"test",lambda:False,self.draft)
        self.assertEqual(r["statusCode"],429)
        self.assertEqual(self.calls,0)
    def test_hold(self):
        r=handle(event(),lambda:"test",self.quota,lambda _:("en",Draft("needs_review","Hold",(),None)))
        self.assertEqual(r["statusCode"],422)
if __name__=="__main__":
    unittest.main()
